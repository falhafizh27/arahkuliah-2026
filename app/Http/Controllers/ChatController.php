<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\PromptTemplate;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Display the student chatbot page with session search, category filter, and quick prompts.
     */
    public function index(Request $request): View
    {
        $userId = Auth::id();
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $sessionsQuery = ChatSession::with('category')
            ->where('user_id', $userId)
            ->latest();

        if ($search !== '') {
            $sessionsQuery->where('title', 'like', '%'.$search.'%');
        }

        if (! empty($categoryId)) {
            $sessionsQuery->where('category_id', $categoryId);
        }

        $sessions = $sessionsQuery->get();

        $activeSessionId = $request->query('session_id');
        if ($activeSessionId) {
            $activeSession = ChatSession::with([
                'category',
                'chatMessages' => fn ($query) => $query->orderBy('id'),
            ])
                ->where('user_id', $userId)
                ->find($activeSessionId);
        } else {
            $activeSession = $sessions->first()?->load([
                'category',
                'chatMessages' => fn ($query) => $query->orderBy('id'),
            ]);
        }

        $categories = Category::orderBy('name')->get();
        $promptTemplates = PromptTemplate::with('category')->orderBy('id')->get();

        return view('chat.index', compact(
            'sessions',
            'activeSession',
            'categories',
            'promptTemplates',
            'search',
            'categoryId'
        ));
    }

    /**
     * Create a new chat session for the authenticated student.
     */
    public function storeSession(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
        ]);

        $session = ChatSession::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
        ]);

        return redirect()
            ->route('chat.index', ['session_id' => $session->id])
            ->with('success', 'Sesi chat baru berhasil dibuat.');
    }

    /**
     * Validate and send a user message to Groq AI API, then store both user and AI messages.
     */
    public function sendMessage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'session_id' => ['nullable', 'exists:chat_sessions,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'message' => ['required', 'string', 'max:4000'],
        ]);

        $userId = Auth::id();

        if (! empty($validated['session_id'])) {
            $session = ChatSession::where('user_id', $userId)
                ->findOrFail($validated['session_id']);
        } else {
            $session = ChatSession::create([
                'user_id' => $userId,
                'category_id' => $validated['category_id'] ?? null,
                'title' => Str::limit($validated['message'], 60),
            ]);
        }

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'user',
            'message' => $validated['message'],
        ]);

        $history = ChatMessage::where('chat_session_id', $session->id)
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        $apiMessages = [
            [
                'role' => 'system',
                'content' => 'Kamu adalah ArahKuliah, penasihat akademik AI untuk mahasiswa di Indonesia. Jawablah dalam bahasa Indonesia dengan singkat, padat, praktis, dan langsung ke inti (maksimal 3–5 poin ringkas, hindari basa-basi panjang) agar seluruh jawaban selalu selesai utuh dan tidak pernah terpotong.',
            ],
        ];

        foreach ($history as $item) {
            $apiMessages[] = [
                'role' => $item->sender === 'ai' ? 'assistant' : 'user',
                'content' => $item->message,
            ];
        }

        $apiKey = (string) config('services.groq.key', '');
        if ($apiKey === '') {
            return redirect()
                ->route('chat.index', ['session_id' => $session->id])
                ->with('error', 'Konfigurasi GROQ_API_KEY belum diatur di server.');
        }

        $model = (string) config('services.groq.model', 'openai/gpt-oss-120b');
        $payload = [
            'model' => $model,
            'messages' => $apiMessages,
            'temperature' => 1,
            'max_completion_tokens' => 2048,
            'top_p' => 1,
            'stream' => false,
            'stop' => null,
        ];

        $reasoningEffort = config('services.groq.reasoning_effort');
        if ($reasoningEffort !== null && $reasoningEffort !== '') {
            $payload['reasoning_effort'] = $reasoningEffort;
        } elseif (Str::contains($model, ['gpt-oss', 'qwq', 'deepseek-r1'])) {
            $payload['reasoning_effort'] = 'medium';
        }

        try {
            $response = Http::withToken($apiKey)
                ->when(app()->environment('local'), fn ($http) => $http->withoutVerifying())
                ->timeout(30)
                ->post('https://api.groq.com/openai/v1/chat/completions', $payload);
        } catch (ConnectionException $e) {
            return redirect()
                ->route('chat.index', ['session_id' => $session->id])
                ->with('error', 'Koneksi ke layanan AI Groq gagal: '.$e->getMessage());
        }

        if (! $response->successful()) {
            return redirect()
                ->route('chat.index', ['session_id' => $session->id])
                ->with('error', 'Gagal terhubung ke layanan AI Groq (HTTP '.$response->status().'). Silakan coba lagi.');
        }

        $aiReply = $response->json('choices.0.message.content');

        if (empty($aiReply)) {
            return redirect()
                ->route('chat.index', ['session_id' => $session->id])
                ->with('error', 'AI tidak mengembalikan jawaban. Silakan coba lagi.');
        }

        ChatMessage::create([
            'chat_session_id' => $session->id,
            'sender' => 'ai',
            'message' => $aiReply,
        ]);

        return redirect()->route('chat.index', ['session_id' => $session->id]);
    }

    /**
     * Delete a chat session owned by the authenticated student.
     */
    public function destroySession(int $id): RedirectResponse
    {
        $session = ChatSession::where('user_id', Auth::id())->findOrFail($id);
        $session->delete();

        return redirect()
            ->route('chat.index')
            ->with('success', 'Sesi chat berhasil dihapus.');
    }
}

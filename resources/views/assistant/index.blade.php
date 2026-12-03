@extends('layouts.app')

@section('title', 'Asisten Gizi AI — NutriScan AI')
@section('page_title', 'AI Nutrition Assistant')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Medical & Educational Disclaimer -->
    <div class="relative overflow-hidden p-5 rounded-[2rem] bg-gradient-to-br from-forest-950 via-forest-900 to-emerald-950 border border-emerald-700/40 shadow-xl flex items-start gap-3.5 text-white">
        <div class="p-2 rounded-xl bg-emerald-100 text-emerald-800 flex-shrink-0">
            <i data-lucide="bot" class="w-5 h-5"></i>
        </div>
        <div class="space-y-1 text-xs text-charcoal-muted">
            <div class="flex items-center gap-2">
                <strong class="text-white font-display">Asisten Nutrisi Edukatif & Berbasis Sains</strong>
                @if(!$isAiConfigured)
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-900">[MODE DEMO]</span>
                @else
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-900">[9ROUTER ACTIVE]</span>
                @endif
            </div>
            <p class="leading-relaxed text-emerald-100/80">
                Asisten ini memberikan saran seputar gizi seimbang, estimasi kalori hidangan, dan ide variasi menu sehat. <em>Peringatan: Bukan pengganti konsultasi medis profesional. Asisten tidak memberikan diagnosis penyakit atau resep terapi klinis.</em>
            </p>
        </div>
    </div>

    <!-- Chat Card Container -->
    <div class="aesthetic-card rounded-[2.5rem] shadow-xl flex flex-col h-[680px] overflow-hidden">

        <!-- Chat Header -->
        <div class="px-6 py-5 bg-cream-100/80 border-b border-cream-300/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-800 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        <i data-lucide="sparkles" class="w-5 h-5 text-emerald-200"></i>
                    </div>
                    <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 border-2 border-white"></span>
                </div>
                <div>
                    <h3 class="text-sm font-black text-forest-950 font-display">NutriScan Assistant</h3>
                    <p class="text-[11px] text-charcoal-muted">Kontekstual: Target {{ $goal->calorie_goal ?: 2000 }} kkal &bull; {{ $goal->protein_goal ?: 60 }}g Protein</p>
                </div>
            </div>

            <!-- Clear Chat Button -->
            <button onclick="clearChatHistory()" class="text-xs text-charcoal-muted hover:text-red-700 font-medium flex items-center gap-1.5 transition">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span class="hidden sm:inline">Mulai Ulang Percakapan</span>
            </button>
        </div>

        <!-- Chat Messages Area -->
        <div id="chatMessages" class="flex-1 p-6 overflow-y-auto space-y-4 custom-scrollbar">

            <!-- Initial Assistant Greeting -->
            <div class="flex items-start gap-3 max-w-[85%]">
                <div class="w-8 h-8 rounded-xl bg-emerald-800 text-white flex items-center justify-center flex-shrink-0 text-xs shadow-sm">
                    <i data-lucide="bot" class="w-4 h-4 text-emerald-200"></i>
                </div>
                <div class="p-4 rounded-2xl rounded-tl-sm bg-cream-100 text-charcoal text-xs sm:text-sm leading-relaxed border border-cream-300/80 shadow-sm space-y-2">
                    <p>
                        Halo <strong>{{ $user->name }}</strong>! Saya asisten gizi pribadi Anda di NutriScan AI.
                    </p>
                    <p>
                        Saya dapat membantu menjelaskan kandungan nutrisi masakan Indonesia, memberikan tips agar target kalori dan protein harian tercapai, atau merekomendasikan alternatif menu sehat. Ada yang ingin Anda tanyakan hari ini?
                    </p>
                </div>
            </div>

        </div>

        <!-- Quick Question Chips -->
        <div class="px-6 py-3 bg-cream-100/80 border-t border-cream-300/70 flex items-center gap-2 overflow-x-auto custom-scrollbar text-[11px]">
            <span class="text-charcoal-light flex-shrink-0 font-semibold">Saran:</span>
            <button onclick="sendQuickPrompt('Berapa estimasi kalori dan makronutrien sepiring nasi goreng telur?')" class="flex-shrink-0 px-3 py-1 rounded-full bg-cream-200 hover:bg-emerald-100 hover:text-emerald-900 border border-stone-300/70 transition">
                Kalori Nasi Goreng Telur?
            </button>
            <button onclick="sendQuickPrompt('Bagaimana cara mudah mencukupi target protein 70g sehari dengan lauk lokal?')" class="flex-shrink-0 px-3 py-1 rounded-full bg-cream-200 hover:bg-emerald-100 hover:text-emerald-900 border border-stone-300/70 transition">
                Tips Capai Protein 70g
            </button>
            <button onclick="sendQuickPrompt('Rekomendasi camilan sehat rendah lemak dan gula di sela jam kuliah.')" class="flex-shrink-0 px-3 py-1 rounded-full bg-cream-200 hover:bg-emerald-100 hover:text-emerald-900 border border-stone-300/70 transition">
                Ide Camilan Sehat
            </button>
        </div>

        <!-- Chat Input Form -->
        <div class="p-4 bg-cream-100/80 border-t border-cream-300/80">
            <form id="chatForm" onsubmit="handleChatSubmit(event)" class="flex items-center gap-2">
                <input type="text" id="chatInput" placeholder="Tanyakan seputar gizi makanan Anda..." autocomplete="off"
                       class="flex-1 px-4 py-3 rounded-2xl border border-stone-300 bg-cream-50 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-emerald-700 transition">

                <button type="submit" id="sendBtn" class="px-5 py-3 rounded-2xl bg-emerald-800 text-white font-bold text-xs sm:text-sm hover:bg-emerald-900 shadow-sm transition flex items-center gap-2 flex-shrink-0">
                    <span>Kirim</span>
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    let conversationHistory = [];
    let isSpeaking = false;

    function formatMarkdown(text) {
        if (!text) return '';
        let html = escapeHtml(text);

        // Bold: **text**
        html = html.replace(/\*\*(.*?)\*\*/g, '<strong class="font-black text-emerald-950">$1</strong>');
        // Italic: *text*
        html = html.replace(/\*(.*?)\*/g, '<em class="text-charcoal font-semibold">$1</em>');
        // Bullet points
        html = html.replace(/^[\*\-]\s+(.*)$/gm, '<li class="ml-4 list-disc">$1</li>');
        // Numbered list
        html = html.replace(/^\d+\.\s+(.*)$/gm, '<li class="ml-4 list-decimal">$1</li>');
        // Line breaks
        html = html.replace(/\n\n/g, '<div class="h-2"></div>');
        html = html.replace(/\n/g, '<br>');

        return html;
    }

    function appendMessage(role, content) {
        const container = document.getElementById('chatMessages');
        const msgId = 'msg-' + Date.now();

        const messageWrapper = document.createElement('div');
        messageWrapper.className = role === 'user'
            ? 'flex items-start justify-end gap-3 max-w-[85%] ml-auto animate-fade-in'
            : 'flex items-start gap-3 max-w-[85%] animate-fade-in';

        if (role === 'user') {
            messageWrapper.innerHTML = `
                <div class="p-4 rounded-2xl rounded-tr-sm bg-gradient-to-r from-emerald-800 to-teal-800 text-white text-xs sm:text-sm leading-relaxed shadow-md">
                    ${escapeHtml(content)}
                </div>
                <div class="w-8 h-8 rounded-xl bg-emerald-950 text-white flex items-center justify-center flex-shrink-0 font-bold text-xs shadow-xs">
                    ${escapeHtml('{{ substr(Auth::user()->name, 0, 1) }}')}
                </div>
            `;
        } else {
            const rawContentEscaped = encodeURIComponent(content);
            messageWrapper.innerHTML = `
                <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-emerald-700 to-emerald-950 text-white flex items-center justify-center flex-shrink-0 text-xs shadow-sm">
                    <i data-lucide="bot" class="w-4 h-4 text-emerald-200"></i>
                </div>
                <div class="space-y-1.5 flex-1">
                    <div class="p-4 rounded-2xl rounded-tl-sm bg-white/95 text-charcoal text-xs sm:text-sm leading-relaxed border border-stone-200/90 shadow-xs">
                        ${formatMarkdown(content)}
                    </div>
                    <div class="flex items-center gap-2 pl-1">
                        <button type="button" onclick="speakMessage(decodeURIComponent('${rawContentEscaped}'), this)"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-800 hover:text-emerald-950 hover:bg-emerald-50 px-2 py-0.5 rounded-lg border border-emerald-200 transition">
                            <i data-lucide="volume-2" class="w-3 h-3"></i>
                            <span>Dengarkan</span>
                        </button>
                        <button type="button" onclick="copyChatMessage(decodeURIComponent('${rawContentEscaped}'), this)"
                            class="inline-flex items-center gap-1 text-[11px] font-bold text-charcoal-muted hover:text-charcoal hover:bg-stone-100 px-2 py-0.5 rounded-lg border border-stone-200 transition">
                            <i data-lucide="copy" class="w-3 h-3"></i>
                            <span>Salin</span>
                        </button>
                    </div>
                </div>
            `;
        }

        container.appendChild(messageWrapper);
        container.scrollTop = container.scrollHeight;
        lucide.createIcons();
    }

    function speakMessage(text, btn) {
        if (!('speechSynthesis' in window)) {
            alert('Fitur Text-to-Speech tidak didukung di browser ini.');
            return;
        }

        if (window.speechSynthesis.speaking) {
            window.speechSynthesis.cancel();
            if (btn) btn.innerHTML = '<i data-lucide="volume-2" class="w-3 h-3"></i> <span>Dengarkan</span>';
            lucide.createIcons();
            return;
        }

        // Clean markdown symbols for cleaner voice
        const cleanText = text.replace(/[\*\#\_]/g, '');
        const utterance = new SpeechSynthesisUtterance(cleanText);
        utterance.lang = 'id-ID';
        utterance.rate = 1.0;

        if (btn) {
            btn.innerHTML = '<i data-lucide="square" class="w-3 h-3 text-rose-600"></i> <span class="text-rose-700">Hentikan Suara</span>';
            lucide.createIcons();
        }

        utterance.onend = () => {
            if (btn) {
                btn.innerHTML = '<i data-lucide="volume-2" class="w-3 h-3"></i> <span>Dengarkan</span>';
                lucide.createIcons();
            }
        };

        utterance.onerror = () => {
            if (btn) {
                btn.innerHTML = '<i data-lucide="volume-2" class="w-3 h-3"></i> <span>Dengarkan</span>';
                lucide.createIcons();
            }
        };

        window.speechSynthesis.speak(utterance);
    }

    function copyChatMessage(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            if (window.playNutriSound) window.playNutriSound('pop');
            if (btn) {
                btn.innerHTML = '<i data-lucide="check" class="w-3 h-3 text-emerald-600"></i> <span class="text-emerald-700">Tersalin!</span>';
                lucide.createIcons();
                setTimeout(() => {
                    btn.innerHTML = '<i data-lucide="copy" class="w-3 h-3"></i> <span>Salin</span>';
                    lucide.createIcons();
                }, 2000);
            }
        });
    }

    function appendTypingIndicator() {
        const container = document.getElementById('chatMessages');
        const indicator = document.createElement('div');
        indicator.id = 'typingIndicator';
        indicator.className = 'flex items-start gap-3 max-w-[85%] animate-fade-in';
        indicator.innerHTML = `
            <div class="w-8 h-8 rounded-xl bg-emerald-800 text-white flex items-center justify-center flex-shrink-0 text-xs">
                <i data-lucide="bot" class="w-4 h-4 text-emerald-200"></i>
            </div>
            <div class="p-3.5 rounded-2xl bg-white text-charcoal-muted text-xs border border-stone-200 flex items-center gap-2 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-700 animate-bounce"></span>
                <span class="w-2 h-2 rounded-full bg-emerald-700 animate-bounce" style="animation-delay: 0.2s"></span>
                <span class="w-2 h-2 rounded-full bg-emerald-700 animate-bounce" style="animation-delay: 0.4s"></span>
                <span class="ml-1 text-[11px] font-semibold text-emerald-950">NutriScan AI sedang merumuskan jawaban gizi...</span>
            </div>
        `;
        container.appendChild(indicator);
        container.scrollTop = container.scrollHeight;
        lucide.createIcons();
    }

    function removeTypingIndicator() {
        const el = document.getElementById('typingIndicator');
        if (el) el.remove();
    }

    async function handleChatSubmit(e) {
        e.preventDefault();
        const input = document.getElementById('chatInput');
        const text = input.value.trim();
        if (!text) return;

        input.value = '';
        appendMessage('user', text);
        conversationHistory.push({ role: 'user', content: text });
        conversationHistory = conversationHistory.slice(-20);
        if (window.playNutriSound) window.playNutriSound('pop');

        appendTypingIndicator();
        document.getElementById('sendBtn').disabled = true;

        try {
            const res = await fetch("{{ route('assistant.chat') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ messages: conversationHistory })
            });

            const data = await res.json();
            removeTypingIndicator();
            document.getElementById('sendBtn').disabled = false;

            if (!res.ok) {
                const validationError = data.errors ? Object.values(data.errors).flat()[0] : null;
                appendMessage('assistant', validationError || data.message || 'Permintaan tidak dapat diproses. Silakan coba kembali.');
                return;
            }

            if (data.success && data.reply) {
                appendMessage('assistant', data.reply);
                conversationHistory.push({ role: 'assistant', content: data.reply });
                if (window.playNutriSound) window.playNutriSound('success');
            } else {
                appendMessage('assistant', data.error_message || 'Maaf, terjadi kendala saat memproses jawaban.');
            }
        } catch (err) {
            removeTypingIndicator();
            document.getElementById('sendBtn').disabled = false;
            appendMessage('assistant', 'Terjadi kesalahan jaringan. Silakan coba kembali.');
        }
    }

    function sendQuickPrompt(prompt) {
        document.getElementById('chatInput').value = prompt;
        document.getElementById('chatForm').dispatchEvent(new Event('submit'));
    }

    function clearChatHistory() {
        if (window.speechSynthesis) window.speechSynthesis.cancel();
        conversationHistory = [];
        const container = document.getElementById('chatMessages');
        container.innerHTML = `
            <div class="flex items-start gap-3 max-w-[85%]">
                <div class="w-8 h-8 rounded-xl bg-emerald-800 text-white flex items-center justify-center flex-shrink-0 text-xs shadow-sm">
                    <i data-lucide="bot" class="w-4 h-4 text-emerald-200"></i>
                </div>
                <div class="p-4 rounded-2xl rounded-tl-sm bg-white text-charcoal text-xs sm:text-sm leading-relaxed border border-stone-200/80 shadow-sm space-y-2">
                    <p>Percakapan diulang. Silakan tanyakan seputar gizi, resep, atau panduan nutrisi harian Anda!</p>
                </div>
            </div>
        `;
        if (window.playNutriSound) window.playNutriSound('pop');
        lucide.createIcons();
    }

    function escapeHtml(string) {
        const div = document.createElement('div');
        div.innerText = string;
        return div.innerHTML;
    }
</script>
@endsection

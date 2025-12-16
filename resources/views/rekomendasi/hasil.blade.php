@extends('layouts.app')

@section('title', 'Hasil Rekomendasi Laptop')

@section('content')
<div class="container py-5">

    <h3 class="fw-bold text-center text-primary mb-3">
        🎯 Hasil Rekomendasi Laptop
    </h3>

    <p class="text-center text-secondary">
        Budget: <b>Rp {{ number_format($budget) }}</b>  
        | Kategori: <b>{{ ucfirst($kategori) }}</b>
    </p>

    <div class="row mt-4">

        @foreach ($hasil as $laptop)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100">

                <div class="card-body">

                    <h5 class="fw-bold">{{ $laptop->nama_laptop }}</h5>

                    <p class="text-primary fw-semibold mb-1">
                        Rp {{ number_format($laptop->harga) }}
                    </p>

                    <p class="small mb-1">⭐ Rating: {{ $laptop->rating }}</p>
                    <p class="small mb-1">📦 Terjual: {{ $laptop->jlh_terjual }}</p>
                    <p class="small mb-1">⚙️ CPU: {{ $laptop->cpu }}</p>
                    <p class="small mb-1">🎮 GPU: {{ $laptop->gpu }}</p>
                    <p class="small mb-1">⚡ RAM: {{ $laptop->ram }} GB</p>
                    <p class="small mb-1">💾 Storage: {{ $laptop->penyimpanan }} GB</p>
                    <p class="small mb-1">🏷️ Brand: {{ $laptop->brand }}</p>

                    <p class="mt-2 fw-bold text-success">
                        Skor Rekomendasi: {{ number_format($laptop->score, 1) }}
                    </p>

                    <a href="{{ $laptop->link_produk }}" target="_blank" class="btn btn-primary w-100 mt-2">
                        🔗 Lihat Produk
                    </a>

                    <!-- 🌟 BUTTON CHAT -->
                    <button class="btn btn-outline-secondary w-100 mt-2 open-chat-btn"
                        data-id="{{ $laptop->id }}"
                        data-nama="{{ $laptop->nama_laptop }}">
                        💬 Tanya tentang laptop ini
                    </button>

                </div>

            </div>
        </div>

        <!-- 🌟 CHAT MODAL -->
        <div class="chat-modal" id="chat-modal-{{ $laptop->id }}" style="display:none;">
            <div class="chat-box shadow-lg">
                <div class="chat-header d-flex justify-content-between align-items-center">
                    <div>💬 Chat tentang: <b>{{ $laptop->nama_laptop }}</b></div>
                    <button class="btn-close close-chat" aria-label="Close"></button>
                </div>

                <div class="chat-messages p-3"
                     style="height:280px; overflow:auto; background:#f8f9fa;"></div>

                <div class="chat-input-area d-flex p-2 border-top">
                    <input type="text" class="form-control chat-input me-2"
                        placeholder="Contoh: Apakah laptop ini kuat untuk Blender?">
                    <button class="btn btn-primary send-chat" data-id="{{ $laptop->id }}">
                        Kirim
                    </button>
                </div>
            </div>
        </div>

        @endforeach

    </div>

</div>
@endsection

@push('styles')
<style>
/* ===========================
   OVERLAY (Background Modal)
   =========================== */
.chat-modal {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(0,0,0,0.45);
    backdrop-filter: blur(4px);
    z-index: 5000;
    padding: 1rem;
    animation: fadeIn .3s ease;
}

/* ===========================
   CHAT BOX
   =========================== */
.chat-box {
    width: 420px;
    max-width: 95%;
    background: #ffffffd9;
    backdrop-filter: blur(12px);
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    animation: scaleUp .25s ease;
}

/* HEADER */
.chat-header {
    background: linear-gradient(135deg, #0d6efd, #4b91ff);
    color: #fff;
    padding: .75rem 1.2rem;
    font-size: 1.05rem;
    font-weight: 600;
    letter-spacing: 0.3px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Close Button */
.chat-header .btn-close {
    filter: brightness(0) invert(1);
    opacity: .8;
}
.chat-header .btn-close:hover {
    opacity: 1;
}

/* CHAT AREA */
.chat-messages {
    height: 300px;
    overflow-y: auto;
    padding: 1rem;
    background: #f4f6f9;
}

/* SCROLLBAR MODERN */
.chat-messages::-webkit-scrollbar {
    width: 7px;
}
.chat-messages::-webkit-scrollbar-track {
    background: #e2e6ea;
    border-radius: 10px;
}
.chat-messages::-webkit-scrollbar-thumb {
    background: #adb5bd;
    border-radius: 10px;
}
.chat-messages::-webkit-scrollbar-thumb:hover {
    background: #6c757d;
}

/* ===========================
   BUBBLE CHAT
   =========================== */

.chat-message-user {
    background: #d1e7dd;
    padding: .6rem .8rem;
    border-radius: .8rem;
    margin-bottom: .7rem;
    align-self: flex-end;
    max-width: 85%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

.chat-message-bot {
    background: #e9ecef;
    padding: .6rem .8rem;
    border-radius: .8rem;
    margin-bottom: .7rem;
    max-width: 85%;
    border-left: 4px solid #0d6efd;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

/* ===========================
   INPUT SECTION
   =========================== */
.chat-input-area {
    background: #fff;
    padding: .85rem;
    border-top: 1px solid #dee2e6;
    display: flex;
    gap: .5rem;
}

.chat-input {
    border-radius: .6rem;
}

/* Send button modern */
.send-chat {
    border-radius: .6rem !important;
    padding-left: 1rem !important;
    padding-right: 1rem !important;
    font-weight: 600;
}

/* ===========================
   ANIMATIONS
   =========================== */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes scaleUp {
    from { transform: scale(.85); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

</style>
@endpush

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {

    // ============================
    // OPEN CHAT MODAL
    // ============================
    document.querySelectorAll(".open-chat-btn").forEach(btn => {
        btn.addEventListener("click", () => {

            const id = btn.dataset.id;
            const modal = document.getElementById(`chat-modal-${id}`);

            if (!modal) {
                console.error("Modal tidak ditemukan untuk ID:", id);
                return;
            }

            modal.style.display = "flex"; // ⭐ untuk memusatkan modal
        });
    });

    // ============================
    // CLOSE CHAT MODAL
    // ============================
    document.querySelectorAll(".close-chat").forEach(btn => {
        btn.addEventListener("click", () => {
            btn.closest(".chat-modal").style.display = "none";
        });
    });

    // ============================
    // SEND CHAT MESSAGE
    // ============================
    document.querySelectorAll(".send-chat").forEach((btn) => {
        btn.addEventListener("click", async () => {

            const id = btn.dataset.id;

            const modal = document.getElementById(`chat-modal-${id}`);
            const input = modal.querySelector(".chat-input");
            const messages = modal.querySelector(".chat-messages");

            const text = input.value.trim();
            if (!text) return;

            // tampilkan pesan user
            messages.innerHTML += `
                <div class="text-end mb-2">
                    <span class="badge bg-primary">${text}</span>
                </div>
            `;
            messages.scrollTop = messages.scrollHeight;
            input.value = "";

            // ⭐ fetch ke backend
            try {
                const res = await fetch("{{ route('chat.laptop') }}", {
                    method: "POST",
                    headers: {
                        "Accept": "application/json",
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        laptop_id: id,
                        message: text
                    })
                });

                const data = await res.json();

                const answer = data.answer || "Bot tidak memberikan jawaban.";

                messages.innerHTML += `
                    <div class="text-start mb-2">
                        <span class="badge bg-secondary">${answer}</span>
                    </div>
                `;
                messages.scrollTop = messages.scrollHeight;

            } catch (error) {
                messages.innerHTML += `
                    <div class="text-start mb-2">
                        <span class="badge bg-danger">Terjadi error saat menghubungi server.</span>
                    </div>
                `;
            }

        });
    });
});
</script>
@endpush



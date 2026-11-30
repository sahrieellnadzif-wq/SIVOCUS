@props([
    'user',
    'size' => 'h-14 w-14',
    'fallbackClass' => 'bg-teal-100 text-xl font-extrabold text-teal-700 dark:bg-teal-950 dark:text-teal-300',
])

@if($user->profile_photo_path)
    @php($modalId = 'avatar-modal-' . $user->id . '-' . uniqid())
    <button
        type="button"
        data-avatar-open="{{ $modalId }}"
        aria-label="Lihat foto profil {{ $user->name }}"
        title="Klik untuk memperbesar foto profil"
        class="group relative shrink-0 cursor-pointer rounded-full ring-2 ring-teal-500/40 ring-offset-2 ring-offset-white transition duration-200 hover:scale-105 hover:ring-teal-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-500 dark:ring-offset-slate-900"
    >
        <img
            src="{{ asset('storage/' . $user->profile_photo_path) }}"
            alt="Foto profil {{ $user->name }}"
            class="{{ $size }} rounded-full object-cover"
        >
    </button>

    <div
        id="{{ $modalId }}"
        data-avatar-modal
        role="dialog"
        aria-modal="true"
        aria-label="Pratinjau foto profil {{ $user->name }}"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/80 p-6 backdrop-blur-md transition-opacity duration-200"
    >
        <button
            type="button"
            data-avatar-close
            aria-label="Tutup pratinjau foto"
            class="absolute right-5 top-5 flex h-10 w-10 cursor-pointer items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
        >
            <svg aria-hidden="true" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
            </svg>
        </button>

        <div data-avatar-card class="flex flex-col items-center gap-4 text-center transition-transform duration-200 scale-95">
            <img
                src="{{ asset('storage/' . $user->profile_photo_path) }}"
                alt="Foto profil {{ $user->name }}"
                class="h-64 w-64 rounded-full object-cover shadow-2xl ring-4 ring-white/15 sm:h-80 sm:w-80"
            >
            <div>
                <p class="text-base font-bold text-white">{{ $user->name }}</p>
                <p class="mt-0.5 text-xs text-slate-300">{{ $user->nim }}</p>
            </div>
        </div>
    </div>

    @once
        <script>
            document.addEventListener('click', (event) => {
                const openBtn = event.target.closest('[data-avatar-open]');
                if (openBtn) {
                    const modal = document.getElementById(openBtn.dataset.avatarOpen);
                    if (!modal) return;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                    document.body.style.overflow = 'hidden';
                    requestAnimationFrame(() => {
                        const card = modal.querySelector('[data-avatar-card]');
                        if (card) {
                            card.classList.remove('scale-95');
                            card.classList.add('scale-100');
                        }
                    });
                    return;
                }

                const closeBtn = event.target.closest('[data-avatar-close]');
                const backdrop = event.target.matches('[data-avatar-modal]') ? event.target : null;
                const modalToClose = closeBtn ? closeBtn.closest('[data-avatar-modal]') : backdrop;

                if (modalToClose) {
                    const card = modalToClose.querySelector('[data-avatar-card]');
                    if (card) {
                        card.classList.remove('scale-100');
                        card.classList.add('scale-95');
                    }
                    modalToClose.classList.add('hidden');
                    modalToClose.classList.remove('flex');
                    document.body.style.overflow = '';
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key !== 'Escape') return;
                document.querySelectorAll('[data-avatar-modal].flex').forEach((modal) => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                    document.body.style.overflow = '';
                });
            });
        </script>
    @endonce
@else
    <div aria-hidden="true" class="flex {{ $size }} shrink-0 items-center justify-center rounded-full {{ $fallbackClass }}">
        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
    </div>
@endif

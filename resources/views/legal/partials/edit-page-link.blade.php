@auth
    @if (auth()->user()->isAdmin())
        <div class="legal-page-editor-controls" role="group" aria-label="Acțiuni pentru {{ $pageTitle }}">
            <button class="legal-page-edit-link" type="button" x-show="!editing" data-legal-editor-toggle
                x-on:click="editing = true"
                aria-controls="legal-page-editor-{{ $pageSlug }}" aria-expanded="false"
                x-bind:aria-expanded="editing" aria-label="Editează {{ $pageTitle }}" title="Editează {{ $pageTitle }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                </svg>
                <span class="sr-only">Editează {{ $pageTitle }}</span>
            </button>

            <div class="legal-page-edit-actions" data-legal-editor-actions hidden role="group"
                aria-label="Acțiuni de editare">
                @error('content')
                    <p class="legal-page-edit-actions__error" role="alert">{{ $message }}</p>
                @enderror
                <p class="legal-page-edit-actions__error" data-legal-editor-load-error hidden role="alert">
                    Editorul nu s-a putut încărca. Reîncarcă pagina și încearcă din nou.
                </p>
                <button type="submit" form="legal-page-editor-{{ $pageSlug }}"
                    class="legal-page-edit-actions__save" aria-label="Salvează {{ $pageTitle }}"
                    title="Salvează">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M5 3h12l4 4v14H3V3h2Z" />
                        <path d="M7 3v6h10V3M7 21v-7h10v7" />
                    </svg>
                </button>
                <button type="button" data-legal-editor-cancel x-on:click="editing = false"
                    class="legal-page-edit-actions__cancel" aria-label="Revino fără să salvezi"
                    title="Înapoi">
                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <path d="M9 14 4 9l5-5" />
                        <path d="M4 9h10a6 6 0 0 1 0 12h-2" />
                    </svg>
                </button>
            </div>
        </div>
    @endif
@endauth

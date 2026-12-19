@auth
    @if (auth()->user()->isAdmin())
        <form id="legal-page-editor-{{ $pageSlug }}" method="POST"
            action="{{ route('admin.legal-pages.update', ['page' => $pageSlug]) }}"
            class="legal-page-edit-form" data-legal-page-form
            data-start-editing="{{ $errors->has('content') ? 'true' : 'false' }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="format" value="rich_text">
            <input type="hidden" name="content" data-legal-rich-output>

            <div class="legal-markdown mt-10 text-base leading-7 text-gray-300"
                data-legal-editor-content aria-label="Editează {{ $pageTitle }}">
                {!! $contentHtml !!}
            </div>

            <div class="legal-rich-editor__toolbar" role="toolbar" aria-label="Formatare text" data-legal-bubble-menu>
                <div class="legal-rich-editor__group" role="group" aria-label="Stil text">
                    <button type="button" data-editor-action="bold" aria-label="Aldin" title="Aldin"><strong>B</strong></button>
                    <button type="button" data-editor-action="italic" aria-label="Italic" title="Italic"><em>I</em></button>
                    <button type="button" data-editor-action="underline" aria-label="Subliniat" title="Subliniat"><u>U</u></button>
                </div>
                <label class="legal-rich-editor__select-label">
                    <span class="sr-only">Mărime font</span>
                    <select data-editor-font-size aria-label="Mărime font">
                        <option value="">Mărime</option>
                        <option value="14px">14 px</option>
                        <option value="16px">16 px</option>
                        <option value="18px">18 px</option>
                        <option value="20px">20 px</option>
                        <option value="24px">24 px</option>
                    </select>
                </label>
                <div class="legal-rich-editor__group" role="group" aria-label="Structură">
                    <button type="button" data-editor-action="paragraph" aria-label="Paragraf" title="Paragraf">P</button>
                    <button type="button" data-editor-action="heading2" aria-label="Titlu" title="Titlu">H2</button>
                    <button type="button" data-editor-action="heading3" aria-label="Subtitlu" title="Subtitlu">H3</button>
                    <button type="button" data-editor-action="bulletList" aria-label="Listă cu marcatori" title="Listă cu marcatori">• Listă</button>
                    <button type="button" data-editor-action="orderedList" aria-label="Listă numerotată" title="Listă numerotată">1. Listă</button>
                </div>
                <div class="legal-rich-editor__group" role="group" aria-label="Indentare">
                    <button type="button" data-editor-action="outdent" aria-label="Micșorează indentarea" title="Micșorează indentarea">←</button>
                    <button type="button" data-editor-action="indent" aria-label="Mărește indentarea" title="Mărește indentarea">→</button>
                </div>
                <div class="legal-rich-editor__group" role="group" aria-label="Istoric">
                    <button type="button" data-editor-action="undo" aria-label="Anulează ultima modificare" title="Anulează">↶</button>
                    <button type="button" data-editor-action="redo" aria-label="Refă modificarea" title="Refă">↷</button>
                </div>
            </div>

        </form>
    @else
        <div class="legal-markdown mt-10 text-base leading-7 text-gray-300">
            {!! $contentHtml !!}
        </div>
    @endif
@else
    <div class="legal-markdown mt-10 text-base leading-7 text-gray-300">
        {!! $contentHtml !!}
    </div>
@endauth

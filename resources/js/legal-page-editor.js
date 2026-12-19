let editorModulesPromise;

function loadEditorModules() {
    if (!editorModulesPromise) {
        editorModulesPromise = Promise.all([
            import('@tiptap/core'),
            import('@tiptap/extension-bubble-menu'),
            import('@tiptap/extension-text-style'),
            import('@tiptap/starter-kit'),
        ]);
    }

    return editorModulesPromise;
}

function createIndentExtension(Extension) {
    return Extension.create({
        name: 'legalIndent',

        addGlobalAttributes() {
            return [
                {
                    types: ['paragraph', 'heading'],
                    attributes: {
                        indent: {
                            default: 0,
                            parseHTML: (element) => Number(element.getAttribute('data-indent')) || 0,
                            renderHTML: (attributes) => {
                                const indent = Number(attributes.indent);

                                return Number.isInteger(indent) && indent > 0 && indent <= 4
                                    ? {
                                        'data-indent': String(indent),
                                        class: `legal-indent-${indent}`,
                                    }
                                    : {};
                            },
                        },
                    },
                },
            ];
        },
    });
}

function updateToolbar(editor, toolbar, fontSizeSelect) {
    const active = {
        bold: editor.isActive('bold'),
        italic: editor.isActive('italic'),
        underline: editor.isActive('underline'),
        paragraph: editor.isActive('paragraph'),
        heading2: editor.isActive('heading', { level: 2 }),
        heading3: editor.isActive('heading', { level: 3 }),
        bulletList: editor.isActive('bulletList'),
        orderedList: editor.isActive('orderedList'),
    };

    toolbar.querySelectorAll('[data-editor-action]').forEach((button) => {
        const action = button.dataset.editorAction;
        const isActive = active[action] ?? false;

        button.classList.toggle('is-active', isActive);
        button.setAttribute('aria-pressed', String(isActive));

        if (action === 'undo') {
            button.disabled = !editor.can().undo();
        } else if (action === 'redo') {
            button.disabled = !editor.can().redo();
        } else if (action === 'outdent' || action === 'indent') {
            const nodeType = editor.isActive('heading') ? 'heading' : 'paragraph';
            const currentIndent = Number(editor.getAttributes(nodeType).indent) || 0;

            button.disabled = action === 'outdent'
                ? currentIndent === 0
                : currentIndent === 4;
        }
    });

    fontSizeSelect.value = editor.getAttributes('textStyle').fontSize ?? '';
}

function runAction(editor, action) {
    const chain = editor.chain().focus();

    switch (action) {
        case 'bold':
            chain.toggleBold().run();
            break;
        case 'italic':
            chain.toggleItalic().run();
            break;
        case 'underline':
            chain.toggleUnderline().run();
            break;
        case 'paragraph':
            chain.setParagraph().run();
            break;
        case 'heading2':
            chain.toggleHeading({ level: 2 }).run();
            break;
        case 'heading3':
            chain.toggleHeading({ level: 3 }).run();
            break;
        case 'bulletList':
            chain.toggleBulletList().run();
            break;
        case 'orderedList':
            chain.toggleOrderedList().run();
            break;
        case 'indent':
        case 'outdent': {
            const nodeType = editor.isActive('heading') ? 'heading' : 'paragraph';
            const currentIndent = Number(editor.getAttributes(nodeType).indent) || 0;
            const direction = action === 'indent' ? 1 : -1;
            const nextIndent = Math.min(4, Math.max(0, currentIndent + direction));

            chain.updateAttributes(nodeType, { indent: nextIndent }).run();
            break;
        }
        case 'undo':
            chain.undo().run();
            break;
        case 'redo':
            chain.redo().run();
            break;
    }
}

async function startEditor(form) {
    const controls = form.closest('section');
    const actions = controls.querySelector('[data-legal-editor-actions]');
    const errorMessage = controls.querySelector('[data-legal-editor-load-error]');

    actions.hidden = false;
    errorMessage.hidden = true;

    if (form._legalEditor) {
        form._legalEditor.setEditable(true);

        return;
    }

    const [
        { Editor, Extension },
        { BubbleMenu },
        { FontSize, TextStyle },
        { default: StarterKit },
    ] = await loadEditorModules();

    const contentElement = form.querySelector('[data-legal-editor-content]');
    const toolbar = form.querySelector('[data-legal-bubble-menu]');
    const fontSizeSelect = toolbar.querySelector('[data-editor-font-size]');
    const initialContent = contentElement.innerHTML;
    const LegalIndent = createIndentExtension(Extension);
    let editor;

    contentElement.innerHTML = '';

    try {
        editor = new Editor({
            element: contentElement,
            content: initialContent,
            editable: true,
            editorProps: {
                attributes: {
                    'aria-label': contentElement.getAttribute('aria-label'),
                    'aria-multiline': 'true',
                },
            },
            extensions: [
                StarterKit.configure({
                    blockquote: false,
                    code: false,
                    codeBlock: false,
                    heading: { levels: [2, 3] },
                    horizontalRule: false,
                    link: { openOnClick: false, autolink: false, linkOnPaste: false },
                    strike: false,
                }),
                TextStyle,
                FontSize,
                LegalIndent,
                BubbleMenu.configure({
                    element: toolbar,
                    appendTo: () => document.body,
                    shouldShow: ({ editor: currentEditor, state }) => currentEditor.isEditable && !state.selection.empty,
                    options: {
                        placement: 'top',
                        strategy: 'fixed',
                        offset: 8,
                        flip: true,
                        shift: { padding: 8 },
                    },
                }),
            ],
            onUpdate: () => {
                if (editor) {
                    updateToolbar(editor, toolbar, fontSizeSelect);
                }
            },
            onSelectionUpdate: () => {
                if (editor) {
                    updateToolbar(editor, toolbar, fontSizeSelect);
                }
            },
        });
    } catch (error) {
        contentElement.innerHTML = initialContent;
        throw error;
    }

    form._legalEditor = editor;
    form._legalInitialContent = initialContent;
    form._legalBubbleMenu = toolbar;

    toolbar.querySelectorAll('[data-editor-action]').forEach((button) => {
        button.addEventListener('mousedown', (event) => event.preventDefault());
        button.addEventListener('click', () => {
            runAction(editor, button.dataset.editorAction);
            updateToolbar(editor, toolbar, fontSizeSelect);
        });
    });

    fontSizeSelect.addEventListener('mousedown', (event) => event.preventDefault());
    fontSizeSelect.addEventListener('change', () => {
        const chain = editor.chain().focus();

        if (fontSizeSelect.value) {
            chain.setFontSize(fontSizeSelect.value).run();
        } else {
            chain.unsetFontSize().run();
        }
    });

    updateToolbar(editor, toolbar, fontSizeSelect);
}

function cancelEditor(form) {
    const controls = form.closest('section');
    const actions = controls.querySelector('[data-legal-editor-actions]');
    const errorMessage = controls.querySelector('[data-legal-editor-load-error]');
    const editor = form._legalEditor;

    actions.hidden = true;
    errorMessage.hidden = true;

    if (!editor) {
        return;
    }

    const contentElement = form.querySelector('[data-legal-editor-content]');
    const toolbar = form._legalBubbleMenu;

    editor.destroy();
    contentElement.innerHTML = form._legalInitialContent;
    form.appendChild(toolbar);
    toolbar.style.visibility = 'hidden';
    toolbar.style.opacity = '0';
    toolbar.style.position = '';
    toolbar.style.left = '';
    toolbar.style.top = '';
    toolbar.style.width = '';

    form._legalEditor = null;
    form._legalInitialContent = null;
    form._legalBubbleMenu = null;
}

function initializeLegalEditors() {
    document.querySelectorAll('[data-legal-page-form]').forEach((form) => {
        const controls = form.closest('section');
        const editButton = controls?.querySelector('[data-legal-editor-toggle]');
        const cancelButton = controls?.querySelector('[data-legal-editor-cancel]');
        const output = form.querySelector('[data-legal-rich-output]');
        const errorMessage = form.querySelector('[data-legal-editor-load-error]');

        editButton?.addEventListener('click', () => {
            startEditor(form).catch((error) => {
                errorMessage.hidden = false;
                console.error('Could not initialize the legal page editor.', error);
            });
        });

        cancelButton?.addEventListener('click', (event) => {
            if (!window.confirm('Dacă te întorci, toate modificările nesalvate vor fi anulate. Ești sigur că vrei să continui?')) {
                event.preventDefault();
                event.stopImmediatePropagation();

                return;
            }

            cancelEditor(form);
        }, { capture: true });

        form.addEventListener('submit', (event) => {
            if (!form._legalEditor) {
                event.preventDefault();
                errorMessage.hidden = false;

                return;
            }

            if (!window.confirm('Ești sigur că vrei să salvezi modificările?')) {
                event.preventDefault();

                return;
            }

            output.value = JSON.stringify(form._legalEditor.getJSON());
        });

        if (form.dataset.startEditing === 'true') {
            startEditor(form).catch((error) => {
                errorMessage.hidden = false;
                console.error('Could not initialize the legal page editor.', error);
            });
        }
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeLegalEditors, { once: true });
} else {
    initializeLegalEditors();
}

document.addEventListener('turbo:load', initializeLegalEditors);

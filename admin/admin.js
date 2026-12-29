// Small helpers shared by the admin pages. Everything also works without them.
document.documentElement.classList.add('js');

document.addEventListener('DOMContentLoaded', () => {
    // Hamburger menu on phones and tablets
    const toggle = document.querySelector('.menu-toggle');
    if (toggle) {
        const menu = document.getElementById('menu');
        const setOpen = open => {
            menu.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', String(open));
        };
        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
        document.addEventListener('click', event => {
            if (!event.target.closest('.rail')) setOpen(false);
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && menu.classList.contains('is-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    }

    // <form data-confirm="Question?">
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            if (!confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    // <button data-copy="id of the field">
    document.querySelectorAll('button[data-copy]').forEach(button => {
        button.addEventListener('click', async () => {
            const field = document.getElementById(button.dataset.copy);
            field.select();
            try {
                await navigator.clipboard.writeText(field.value);
                button.textContent = 'Copied';
            } catch {
                button.textContent = 'Press Ctrl+C'; // clipboard needs https
            }
        });
    });

    // <select data-autosubmit>
    document.querySelectorAll('select[data-autosubmit]').forEach(select => {
        select.addEventListener('change', () => select.form.submit());
    });

    // <input data-filter="#list"> hides rows that do not contain the typed text
    const plain = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    document.querySelectorAll('input[data-filter]').forEach(input => {
        const rows = [...document.querySelectorAll(input.dataset.filter + ' > .row')];
        const texts = rows.map(row => plain(row.querySelector('.row-main').textContent));
        const nothing = document.getElementById('no-match');
        const filter = () => {
            const words = plain(input.value).split(/\s+/).filter(Boolean);
            let shown = 0;
            rows.forEach((row, i) => {
                row.hidden = !words.every(word => texts[i].includes(word));
                if (!row.hidden) shown++;
            });
            nothing.hidden = shown > 0;
        };
        input.addEventListener('input', filter);
        filter();
    });

    // Czech / English switch, visible on phones only
    const languages = document.querySelector('.languages');
    const buttons = [...document.querySelectorAll('.language-switch button')];
    const show = lang => {
        languages.dataset.show = lang;
        buttons.forEach(b => b.setAttribute('aria-pressed', String(b.value === lang)));
    };
    buttons.forEach(b => b.addEventListener('click', () => show(b.value)));

    // SEO: count characters and show the text in the Google preview while typing
    document.querySelectorAll('[data-advice]').forEach(field => {
        const help = field.parentElement.querySelector('.form-help');
        const advice = help.textContent;
        const preview = document.getElementById(field.dataset.preview);
        const update = () => {
            const text = field.value.trim() || field.placeholder;
            preview.textContent = text;
            help.textContent = `${advice}, now ${[...text].length}`;
            help.classList.toggle('is-bad', [...text].length > Number(field.dataset.advice));
        };
        field.addEventListener('input', update);
        update();
    });

    const editor = document.getElementById('editor');
    if (editor) {
        // A required field may be on the language that is not shown: switch to it
        let switched = false;
        editor.addEventListener('invalid', event => {
            const panel = event.target.closest('[data-lang]');
            if (!switched && panel) show(panel.dataset.lang);
            switched = true;
            setTimeout(() => { switched = false; });
        }, true);

        // Warn before leaving with unsaved changes
        let changed = false;
        editor.addEventListener('input', () => { changed = true; });
        editor.addEventListener('submit', () => { changed = false; });
        window.addEventListener('beforeunload', event => {
            if (changed) event.preventDefault();
        });

        // Image preview, from the path or from the chosen file
        const preview = document.getElementById('image-preview');
        const path = document.getElementById('image_path');
        const file = document.getElementById('image_file');
        const update = () => {
            const src = file.files[0] ? URL.createObjectURL(file.files[0]) : path.value.trim();
            preview.hidden = !src;
            // /images/photo.jpg starts in the folder of the website, which is above the admin
            if (src) preview.src = /^\/(?!\/)/.test(src) ? '..' + src : src;
        };
        preview.addEventListener('error', () => { preview.hidden = true; });
        path.addEventListener('change', update);
        file.addEventListener('change', update);
        update();
    }
});

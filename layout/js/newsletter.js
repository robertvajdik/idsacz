// Robot check for the news subscription in the footer.
// Google's script is loaded only when somebody starts using the form.
(function () {
    var form = document.querySelector('.block_newsletter[data-sitekey]');
    if (!form) return;
    var key = form.getAttribute('data-sitekey');
    var button = form.querySelector('button');
    var error = form.querySelector('.newsletter_error');
    var loading;

    function load() {
        loading = loading || new Promise(function (resolve, reject) {
            if (window.grecaptcha && window.grecaptcha.ready) { // some pages already have it
                window.grecaptcha.ready(resolve);
                return;
            }
            var script = document.createElement('script');
            script.src = form.getAttribute('data-script') + '?render=' + encodeURIComponent(key);
            script.onload = function () { window.grecaptcha.ready(resolve); };
            script.onerror = function () { loading = null; reject(); };
            document.head.appendChild(script);
        });
        return loading;
    }

    form.addEventListener('focusin', function () { load().catch(function () {}); });
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        button.disabled = true;
        error.hidden = true;
        load().then(function () {
            return window.grecaptcha.execute(key, { action: 'newsletter' });
        }).then(function (token) {
            form.elements.recaptcha_token.value = token;
            form.submit();
        }).catch(function () {
            error.hidden = false;
            button.disabled = false;
        });
    });
    // Coming back with the Back button restores the page as it was
    window.addEventListener('pageshow', function () { button.disabled = false; });
})();

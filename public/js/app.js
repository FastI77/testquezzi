// QuizPlatform — global JS utilities

// CSRF helper for fetch requests
window.apiFetch = function(url, options = {}) {
    return fetch(url, {
        ...options,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': window.CSRF_TOKEN,
            'Accept': 'application/json',
            ...(options.headers || {}),
        },
    });
};

// Auto-uppercase join code input
document.querySelectorAll('input[name="join_code"]').forEach(function(input) {
    input.addEventListener('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    });
});

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('a, button').forEach(function (el) {
            const label = (el.innerText || '').trim().toLowerCase();
            if (label.includes('book trial class')) {
                el.style.cursor = 'pointer';
                el.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (el.tagName.toLowerCase() !== 'a' || !el.getAttribute('href') || el.getAttribute('href') === '#') {
                        e.preventDefault();
                        window.open("https://wa.me/6282140000477?text=Assalamu'alaikum%20JACOS,%20saya%20ingin%20mendaftar%20Book%20Trial%20Class.", '_blank');
                    }
                });
            } else if (label.includes('enquire admission')) {
                el.style.cursor = 'pointer';
                el.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (el.tagName.toLowerCase() !== 'a' || !el.getAttribute('href') || el.getAttribute('href') === '#') {
                        e.preventDefault();
                        window.location.href = '{{ url("/admission") }}';
                    }
                });
            }
        });
    });
</script>
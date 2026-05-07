</div>
</div>
</div>

<script>

document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.getElementById('adminSidebar').classList.toggle('open');
});

document.querySelectorAll('.confirm-delete').forEach(btn => {
    btn.addEventListener('click', e => {
        if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
            e.preventDefault();
        }
    });
});

setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity .4s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 400);
    });
}, 5000);

document.querySelectorAll('input[type=file][data-preview]').forEach(input => {
    input.addEventListener('change', function() {
        const prev = document.getElementById(this.dataset.preview);
        if (prev && this.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                prev.innerHTML = `<img src="${e.target.result}">`;
            };
            reader.readAsDataURL(this.files[0]);
        }
    });
});
</script>
</body>
</html>

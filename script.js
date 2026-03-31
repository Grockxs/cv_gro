document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('profile_pic');
    const imagePreview = document.getElementById('img-preview');

    fileInput.addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                imagePreview.src = e.target.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    const inputs = document.querySelectorAll('input, textarea');
    inputs.forEach(input => {
        input.addEventListener('focus', () => {
            // Apply a slight maroon glow to the container on focus
            input.parentElement.style.transition = "0.3s ease";
            input.parentElement.style.transform = "translateX(5px)";
        });
        input.addEventListener('blur', () => {
            input.parentElement.style.transform = "translateX(0)";
        });
    });
});

document.getElementById('otherCheck').addEventListener('change', function() {
    var otherText = document.getElementById('otherText');
    if (this.checked) {
        otherText.style.display = 'block';
    } else {
        otherText.style.display = 'none';
        otherText.value = '';
    }
});
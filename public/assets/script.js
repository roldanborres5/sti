// Showing age
document.getElementById('birthdate').addEventListener('change', function() {
    var birthdate = new Date(this.value);
    var today = new Date();
    var age = today.getFullYear() - birthdate.getFullYear();
    var monthDifference = today.getMonth() - birthdate.getMonth();

    if (monthDifference < 0 || (monthDifference === 0 && today.getDate() < birthdate.getDate())) {
        age--;
    }

    document.getElementById('age').value = age;
});

document.getElementById('numberInput').addEventListener('input', function (e) {
    var value = e.target.value;
    if (value.length > 11) {
        e.target.value = value.slice(0, 11);
    }
});

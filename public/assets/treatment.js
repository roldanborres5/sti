document.getElementById('otherCheck').addEventListener('change', function() { 
    var otherText = document.getElementById('otherText'); 
    var hiddenOther = document.getElementById('hiddenOther'); 
    if (this.checked) { 
        otherInput.style.display = 'block'; 
        hiddenOther.value = 'Other: '; 
    } 
    else { 
        otherInput.style.display = 'none'; 
        hiddenOther.value = ''; 
        otherInput.value = ''; 
    }
});

document.getElementById('otherInput').addEventListener('input', function() { 
    var hiddenOther = document.getElementById('hiddenOther'); 
    hiddenOther.value = 'Other: ' + this.value; 
});

document.getElementById('treatment').addEventListener('submit', function(event) { 
    var checkboxes = document.querySelectorAll('input[name="typesti[]"]'); 
    var isChecked = Array.from(checkboxes).some(checkbox => checkbox.checked); 
    if (!isChecked) { event.preventDefault(); 
        alert('Please check at least one condition to proceed.'); 
    } 
});



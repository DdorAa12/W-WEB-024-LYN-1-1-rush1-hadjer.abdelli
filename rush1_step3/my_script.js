<script>
    let myForm = document.getElementById('myform');

    myform.addEventListener('submit', function(e){
    	let myInput = document.getElementById('nom');
        let myError = document.getElementById('error');
        
        if (myInput.value.trim() == "") {
        
        myError.innerHTML = "Erreur";
        myError.style.color = 'red';
        e.preventDefault();
        }
    });
    
    
</script>
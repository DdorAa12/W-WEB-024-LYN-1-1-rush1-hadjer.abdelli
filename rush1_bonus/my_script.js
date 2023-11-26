
let myForm = document.getElementById('myform');
var nom = document.getElementById('nom');
var email = document.getElementById('email');
var tel = document.getElementById('tel');
var website = document.getElementById('website');
var date = document.getElementById('date');
var errornom = document.getElementById('errornom');
var erroremail = document.getElementById('erroremail');
var errortel = document.getElementById('errortel');
var objsexe = document.getElementsByName('sexe');
var errcpass = document.getElementById('errcpass')


myForm.addEventListener('submit', valid_f);

function valid_f(e){
    if (nom.value.trim() == ""){
        e.preventDefault();
        errornom.innerHTML = "Veuillez entrez votre nom";
        errornom.style.color = 'red';
        nom.style.border = "2px solid red";
    }
     if (email.value.trim() == ""){
        e.preventDefault();
        erroremail.innerHTML = "Veuillez entrez votre email";
        erroremail.style.color = 'red';
        email.style.border = "2px solid red";
    } 
     if (tel.value.trim() == ""){
        e.preventDefault();
        errortel.innerHTML = "Veuillez entrez votre numéro de téléphone";
        errortel.style.color = 'red';
        tel.style.border = "2px solid red";
    }

    var found = false;
     
    for (var i = 0; i < objsexe.length; i++)
    {
        if (objsexe[i].checked)
            found = true;
    }
     
    if (!found) {
        e.preventDefault();
        errorsexe.innerHTML = "Veuillez selectioner votre sexe";
        errorsexe.style.color = 'red';
    }
    if (website.value.trim() == ""){
        e.preventDefault();
        errorwebsite.innerHTML = "Veuillez entrez votre site web";
        errorwebsite.style.color = 'red';
        website.style.border = "2px solid red";
    }


    if (password.value.trim() != confirmpassword.value.trim() ){
        e.preventDefault();
        errcpass.innerHTML = "Votre mot de passe ne corespond pas";
        errcpass.style.color = 'red';

    }

}









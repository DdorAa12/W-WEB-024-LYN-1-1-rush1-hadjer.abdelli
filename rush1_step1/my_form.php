<!DOCTYPE html>

<head>

    <script src="../rush1_step3/my_script.js" defer></script>
</head>

<body>

<section class="forms"> 
<div class="formulaire">
<form action="my_navigator.php" method="post" id="myform"> 

    <div class="sexe" name="sexe">
    <p>Sexe :</p>
    <input type="radio" id="homme" name="sexe" value="Homme">
    <label for="homme">Homme</label><br>
    <input type="radio" id="femme" name="sexe" value="Femme">
    <label for="femme">Femme</label><br>
    <input type="radio" id="autres" name="sexe" value="Autres">
    <label for="autres">Autres</label>
    </div>

    <div class="civilite">
        <label for="civilite-select">Civilité :</label>

    <select name="civilite" id="civilite-select">
    <option value="">Selectionner votre civilité</option>
    <option value="M.">M.</option>  
    <option value="Mme">Mme</option>
    </select>
    </div>

    <div class="nom">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" >
    </div>

    <div class="email">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" >
    </div>
    <div class="password">
        <label for="pass">Mot de passe: </label>
        <input type="password" id="pass" name="pass" minlength="4" required >
        <label for="confirmpass">Confirmer votre mot de passe: </label>
        <input type="password" id="confirmpass" name="confirmpass" minlength="4" required >

      </div>

    <div class="tel">
        <label for="tel">Telephone</label>
        <input type="tel" name="tel" id="tel" pattern="[0-9]{3}[0-9]{3}[0-9]{4}">
    </div>

    <div class="website">
        <label for="website">Website</label>
        <input type="url" id="website" >
    </div>

    <div class="field">
        <label>Date</label>
        <input type="date" id="date" name="datedenaissance" placeholder="dd-mm-yyyy" >
      </div>


    <div class="hobbies">
        <p>hobbies :</p>
        <input type="checkbox" id="jeux-video" name="hobbies" value="Jeux video">
        <label for="jeux-video">Jeux video</label>
        <input type="checkbox" id="Cinema" name="hobbies" value="Cinema">
        <label for="Cinema">Cinema</label>
        <input type="checkbox" id="Lecture" name="hobbies" value="Lecture">
        <label for="Lecture">Lecture</label>
        <input type="checkbox" id="Sport" name="hobbies"  value="Sport">
        <label for="Sport">Sport</label>
        <input type="checkbox" id="Informatique" name="hobbies" value="Informatique">
        <label for="Informatique">Informatique</label>
     </div>

    <input type="hidden" value="my first website">
    <span id="error"></span>

    <button type="submit" id="submit"> Valider </button>

</form>  
</div>


</section>





</body>

</html>
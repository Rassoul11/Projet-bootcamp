<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/inscription.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I D C</title>
</head>
<body>
            <img id="logo" src="images/logo.png" alt="">
        <div class= "container">
             <h1> Inscription</h1>
             <p> Veuillez remplir vos informations</p>
            
        
         <form action="">
            
             <div class="nom">
                  <input type="text" id="nm" placeholder="Nom" >
            </div>

            <div class="prenom">
                  <input type="text" id="pre" placeholder="Prenom" >
            </div>

            <div class="email">
                  <input type="text" id="mail" placeholder="E-Mail" >
            </div>

            <div class="age">
                  <input type="number" id="ag" placeholder="Age" >
            </div>

            <div class="genre">
                  <input type="text" id="gen" placeholder="Genre" >
            </div>

            <div class="niveau">
                  <input type="text" id="niv" placeholder="Niveau" >
            </div>

            <div class="telphone">
                  <input type="number" id="tel" placeholder="N° Tél" >
            </div>

            <div class="adresse">
                  <input type="text" id="add" placeholder="Adresse" >
            </div>
           
            <div id="message" >
             <textarea name="Message" id="mess" cols="30" rows="10" placeholder="Message"></textarea >
            </div>

          <hr>
             <div id ="boutton">
             <button type="submit" class="btn">Valider</button>
             </div>

          </form>
        </div>
</body>
</html>
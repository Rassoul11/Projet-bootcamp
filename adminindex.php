
<!DOCTYPE html>
<html>
   <head>
      <!-- Basic -->
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <!-- Mobile Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <!-- Site Metas -->
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="images/favicon.png" type="">
      <title>Famms - Fashion HTML Template</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
      <!-- font awesome style -->
      <link href="css/font-awesome.min.css" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="css/style.css" rel="stylesheet" />
      <!-- responsive style -->
      <link href="css/responsive.css" rel="stylesheet" />
   </head>
   <body class="sub_page">
      <div class="hero_area">
      <?php include('include/headeradmin.php');?>

      </div>
      <!-- inner page section -->
      <section class="inner_page_head">
         <div class="container_fuild">
            <div class="row">
               <div class="col-md-12">
                  <div class="full">
                     <h3>Liste des messages</h3>
                  </div>
               </div>
            </div>
         </div>
      </section>

      <?php
         include("database/connect.php");
        
        $affiche = "SELECT * FROM contact";
        $res = $sdb->prepare($affiche);
        $res->execute();
        $message= $res->fetchAll();

      
    ?>
      <!-- Table Product -->
      <div class="card border-danger">
          
          <div class="card-body">
              <div class="row">
                  
              </div>
              <table class="table table-striped">
                  <thead>
                      <tr>
                          <th>ID</th>
                          <th>Nom</th>
                          <th>E-mail</th>
                          <th>Sujet</th>
                          <th>Message</th>
                          <th style="width: 20%;">Actions</th>
                      </tr>
                  </thead>
                  
                      <tbody>
      <?php foreach ($message as $mess){ ?>
      <tr>
      <td><?= $mess['id_contact'] ?> </td>
      <td><?= $mess['username'] ?> </td>
      <td><?= $mess['email'] ?> </td>
      <td><?= $mess['sujet'] ?> </td>
      <td><?= $mess['message'] ?></td>
  
      <td>
                          <a  href="detail.php?id=<?= $mess['id_contact'];?>" class="btn btn-sm btn-info"   href="show.php?id="><i class="fa fa-eye"></i></a>
                          
                              <a onclick="return confirm('Voulez-vous vraiment supprimer cet enrégistrement?')" href="supprimer.php?id=<?= $mess['id_contact'];?>" class="btn btn-sm btn-danger" ><i class="fa fa-trash"></i></a>
                              
                          </td>
                      
             
      </tr>
      <?php } ?>
                          
                  </tbody>
              </table>
          </div>
      <?php include('include/footerhome.php');?>
      <!-- jQery -->
      <script src="js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="js/custom.js"></script>

   </body>
</html>


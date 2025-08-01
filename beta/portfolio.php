<?php 
$title = "Portfolio";
include "includes/header.php";
$servername = "localhost";
$username = "crazsgiz_portfolio";
$password = ")rbOIB?jX*Qz";
$db = "crazsgiz_portfolio";
$conn = new mysqli($servername, $username, $password , $db);

$sql = "SELECT * FROM portfolio";
$result = mysqli_query($conn, $sql);
?>


<section class="portfoliosec">
  <div class="container">
    <div class="row">
      <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-12 col-xxl-12">
        <div class="portfoliotext">
          <h1>Our Portfolio</h1>
          <p>Explore our portfolio at KDP Illustrations, where creativity knows no bounds. Discover how we can turn your stories into captivating visual journeys.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="portfoliomainlistsec">
  <img  src="images/top_layer.png" class="img-fluid toplayer" alt="img">
  <div class="container">
    <div class="row">
        <?php foreach($result as $key => $val ){?> 
        <div class="col-12 col-sm-12 col-md-3 col-lg-3 col-xl-3 col-xxl-3">
          <div class="flex-card">
           <div class="circle-wrapper">
            <a data-fancybox data-src="<?php echo $val["img_path"];?>" class="lightbox-new">
             <img src="<?php echo $val["img_path"];?>" class="img-fluid thumb" alt="img">    
            </a>   
           </div>
           <h3 class="heading-regular"><?php echo $val["heading"];?></h3>
         
          </div>    
        </div>
         <?php } ?>
        
    </div>
    
  </div>
  <img src="images/bootom_layer.png" class="img-fluid bottomlayer" alt="img">
</section>




<?php include "includes/contact.php"   ?>

<?php include "includes/footer.php"   ?>
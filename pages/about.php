<?php
include '../config.php';
include '../includes/header.php';
include '../includes/navbar.php';

$result = mysqli_query($conn, "SELECT * FROM posts WHERE slug='background-kota-manado'");
$post = mysqli_fetch_assoc($result);
?>
<section class="container">
  <h2><?php echo $post['title']; ?></h2>
  <p><?php echo $post['content']; ?></p>
</section>
<?php include '../includes/footer.php'; ?>

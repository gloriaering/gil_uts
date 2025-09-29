<?php
include 'config.php';
include 'includes/header.php';
include 'includes/navbar.php';

$result = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 3");
?>

<style>
/* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Hero Section */
.hero {
  height: 100vh;
  background: url('assets/img/manado-bg.jpg') no-repeat center center/cover;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
}
.hero .overlay {
  background: rgba(0, 0, 0, 0.6);
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  text-align: center;
  color: #fff;
  padding: 20px;
}
.hero h1 {
  font-size: 3rem;
  margin-bottom: 10px;
  animation: fadeDown 1s ease-in-out;
}
.hero p {
  font-size: 1.3rem;
  max-width: 700px;
  animation: fadeUp 1.2s ease-in-out;
}
@keyframes fadeDown {
  from {opacity:0; transform:translateY(-30px);}
  to {opacity:1; transform:translateY(0);}
}
@keyframes fadeUp {
  from {opacity:0; transform:translateY(30px);}
  to {opacity:1; transform:translateY(0);}
}

/* Container */
.container {
  max-width: 1100px;
  margin: 40px auto;
  padding: 0 20px;
  color: #333;
}

/* Section Title */
.container h2 {
  font-size: 2rem;
  text-align: center;
  margin-bottom: 30px;
  position: relative;
}
.container h2::after {
  content: '';
  display: block;
  width: 80px;
  height: 3px;
  background: #ff4500;
  margin: 10px auto 0;
  border-radius: 2px;
}

/* Cards */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 25px;
}
.card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  overflow: hidden;
  transition: transform .3s, box-shadow .3s;
}
.card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.25);
}
.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}
.card h3 {
  font-size: 1.4rem;
  margin: 15px;
  color: #222;
}
.card p {
  font-size: 1rem;
  margin: 0 15px 15px;
  color: #555;
}
.card a {
  display: inline-block;
  margin: 0 15px 20px;
  padding: 10px 18px;
  background: #ff4500;
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  transition: background .3s;
}
.card a:hover {
  background: #e63900;
}

/* Responsive Hero */
@media(max-width:768px){
  .hero h1 { font-size: 2.2rem; }
  .hero p { font-size: 1rem; }
}
</style>

<section class="hero">
  <div class="overlay">
    <div class="container hero-content">
      <h1>Selamat Datang di Manado</h1>
      <p>Kota penuh budaya, kuliner, dan keindahan alam.</p>
    </div>
  </div>
</section>

<section class="container">
  <h2>Konten Terbaru</h2>
  <div class="cards">
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="card">
        <?php if($row['image']): ?>
          <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
        <?php endif; ?>
        <h3><?php echo $row['title']; ?></h3>
        <p><?php echo $row['excerpt']; ?></p>
        <a href="pages/culture.php?slug=<?php echo $row['slug']; ?>">Baca selengkapnya</a>
      </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>

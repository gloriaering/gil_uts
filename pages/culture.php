<?php
include '../config.php';
include '../includes/header.php';
include '../includes/navbar.php';

// ambil slug dari URL
$slug = isset($_GET['slug']) ? $_GET['slug'] : null;

if ($slug) {
    // detail artikel
    $stmt = $conn->prepare("SELECT * FROM posts WHERE slug = ?");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $post = $result->fetch_assoc();
} else {
    // daftar semua artikel
    $result = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC");
}
?>

<style>
.culture-container {
  max-width: 1000px;
  margin: 100px auto 40px;
  padding: 20px;
  color: #333;
}
.culture-container h1 {
  text-align: center;
  font-size: 2.2rem;
  margin-bottom: 20px;
}
.culture-container img {
  width: 100%;
  border-radius: 10px;
  margin: 20px 0;
}
.culture-container p {
  line-height: 1.7;
  margin-bottom: 20px;
  font-size: 1.05rem;
  color: #444;
}
.culture-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 25px;
  margin-top: 30px;
}
.culture-card {
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.15);
  overflow: hidden;
  transition: transform .3s, box-shadow .3s;
}
.culture-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.25);
}
.culture-card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
}
.culture-card h3 {
  font-size: 1.3rem;
  margin: 15px;
  color: #222;
}
.culture-card p {
  font-size: 0.95rem;
  margin: 0 15px 15px;
  color: #555;
}
.culture-card a {
  display: inline-block;
  margin: 0 15px 20px;
  padding: 8px 15px;
  background: #ff4500;
  color: #fff;
  border-radius: 8px;
  text-decoration: none;
  font-size: 0.9rem;
  transition: background .3s;
}
.culture-card a:hover {
  background: #e63900;
}
</style>

<div class="culture-container">
<?php if ($slug && $post): ?>
    <h1><?php echo $post['title']; ?></h1>
    <?php if($post['image']): ?>
        <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>">
    <?php endif; ?>
    <p><?php echo nl2br($post['content']); ?></p>
<?php elseif ($slug && !$post): ?>
    <h1>Artikel tidak ditemukan</h1>
<?php else: ?>
    <h1>Daftar Budaya Sulawesi Utara</h1>
    <div class="culture-list">
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="culture-card">
          <?php if($row['image']): ?>
            <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
          <?php endif; ?>
          <h3><?php echo $row['title']; ?></h3>
          <p><?php echo substr($row['excerpt'],0,120).'...'; ?></p>
          <a href="culture.php?slug=<?php echo $row['slug']; ?>">Baca Selengkapnya</a>
        </div>
      <?php endwhile; ?>
    </div>
<?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>

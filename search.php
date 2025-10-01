<?php
// search.php
// --- DB connection ---
$host = "localhost";
$user = "root";
$password = "";
$database = "php_project";

$conn = new mysqli($host, $user, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- get query ---
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

// prepare results array
$results = [];
$total = 0;

if ($q !== '') {
    $like = "%{$q}%";
    $sql = "SELECT product_id, product_name, product_description, product_price, product_category, product_image1
            FROM products
            WHERE product_name LIKE ? OR product_description LIKE ? OR product_category LIKE ?
            ORDER BY product_id DESC
            LIMIT 200";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $like, $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
    $total = count($results);
    $stmt->close();
}

$conn->close();
?>
<?php include('layouts/header.php'); ?>

<section id="search-results" class="my-5 py-5">
  <div class="container text-center mt-5">
    <h3>Search results<?php echo $q !== '' ? ' for "' . htmlspecialchars($q) . '"' : ''; ?></h3>
    <hr class="mx-auto">
    <p><?php echo $q === '' ? 'Type something in the search box to find products.' : $total . ' result' . ($total == 1 ? '' : 's'); ?></p>
  </div>

  <div class="row mx-auto container-fluid">
    <?php if ($q === ''): ?>
      <div class="container"><p class="text-center">Please enter a search term.</p></div>
    <?php elseif ($total === 0): ?>
      <div class="container"><p class="text-center">No products found for "<?php echo htmlspecialchars($q); ?>".</p></div>
    <?php else: ?>
      <?php foreach ($results as $row): ?>
        <div class="product text-center col-lg-3 col-md-4 col-sm-6 mb-4">
          <img class="img-fluid mb-3" 
               src="assets/imgs/<?php echo htmlspecialchars(trim($row['product_image1'])); ?>" 
               alt="<?php echo htmlspecialchars($row['product_name']); ?>" 
               style="height:300px;object-fit:cover;width:100%;" />

          <div class="star mt-2">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>

          <h5 class="p-name"><?php echo htmlspecialchars($row['product_name']); ?></h5>
          <h4 class="p-price">$ <?php echo number_format($row['product_price'], 2); ?></h4>
          <a href="single_product.php?product_id=<?php echo urlencode($row['product_id']); ?>"><button class="buy-btn">Buy Now</button></a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<?php include('layouts/footer.php'); ?>

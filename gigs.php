<?php
require 'config.php';
$page_title = 'All Gigs';
include 'header.php';

// Pagination & Filter
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 9;
$offset = ($page - 1) * $limit;

$where = $params = [];
if (!empty($_GET['search'])) {
    $where[] = "(g.title LIKE ? OR g.description LIKE ? OR u.name LIKE ?)";
    $search = '%' . sanitize($_GET['search']) . '%';
    $params[] = $search; $params[] = $search; $params[] = $search;
}
if (!empty($_GET['category'])) {
    $where[] = "g.category = ?";
    $params[] = sanitize($_GET['category']);
}
if (!empty($_GET['min_price'])) {
    $where[] = "g.price >= ?";
    $params[] = floatval($_GET['min_price']);
}
if (!empty($_GET['max_price'])) {
    $where[] = "g.price <= ?";
    $params[] = floatval($_GET['max_price']);
}

$sql = "SELECT g.*, u.name as freelancer_name, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
        FROM gigs g 
        JOIN users u ON g.user_id = u.id 
        LEFT JOIN ratings r ON g.id = r.gig_id";
if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " GROUP BY g.id ORDER BY g.created_at DESC LIMIT $limit OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$gigs = $stmt->fetchAll();

// Count total for pagination
$count_sql = "SELECT COUNT(*) FROM gigs g JOIN users u ON g.user_id = u.id";
if (!empty($where)) {
    $count_sql .= " WHERE " . implode(' AND ', array_slice($where, 0, count($where)));
}
$count_stmt = $pdo->prepare($count_sql);
$count_params = array_slice($params, 0, -2);
$count_stmt->execute($count_params);
$total_gigs = $count_stmt->fetchColumn();
$total_pages = ceil($total_gigs / $limit);
?>

<h1>Browse All Gigs (<?php echo $total_gigs; ?> found)</h1>

<!-- Advanced Filter -->
<div class="card mb-4 shadow-sm">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="search" class="form-control" placeholder="Search title, desc, freelancer..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    <option value="webdev" <?php echo ($_GET['category'] ?? '') == 'webdev' ? 'selected' : ''; ?>>Web Dev</option>
                    <option value="design" <?php echo ($_GET['category'] ?? '') == 'design' ? 'selected' : ''; ?>>Design</option>
                    <option value="video" <?php echo ($_GET['category'] ?? '') == 'video' ? 'selected' : ''; ?>>Video</option>
                    <option value="writing" <?php echo ($_GET['category'] ?? '') == 'writing' ? 'selected' : ''; ?>>Writing</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="min_price" class="form-control" placeholder="Min $" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <input type="number" name="max_price" class="form-control" placeholder="Max $" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="gigs.php" class="btn btn-outline-secondary w-100 mt-1">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Gigs Grid -->
<div class="row g-4">
    <?php if (empty($gigs)): ?>
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4>No gigs match your filters</h4>
                <p><a href="gigs.php" class="btn btn-primary">View All Gigs</a></p>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($gigs as $gig): ?>
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 shadow-sm hover-lift">
                    <?php if ($gig['portfolio_image']): ?>
                        <img src="assets/uploads/<?php echo htmlspecialchars($gig['portfolio_image']); ?>" class="card-img-top" alt="Portfolio" style="height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <span class="text-muted">No image</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-1"><?php echo sanitize($gig['title']); ?></h5>
                            <span class="badge bg-success">$<?php echo number_format($gig['price'], 2); ?></span>
                        </div>
                        
                        <p class="card-text small"><?php echo substr(sanitize($gig['description']), 0, 120); ?>...</p>
                        
                        <div class="mb-2">
                            <span class="badge bg-info"><?php echo ucfirst(sanitize($gig['category'])); ?></span>
                            <?php if ($gig['avg_rating']): ?>
                                <span class="badge bg-warning text-dark ms-1">⭐ <?php echo number_format($gig['avg_rating'], 1); ?></span>
                                <small class="text-muted ms-1">(<?php echo $gig['review_count']; ?>)</small>
                            <?php endif; ?>
                        </div>
                        
                        <p class="small mb-2 text-muted">by <strong><?php echo sanitize($gig['freelancer_name']); ?></strong></p>
                        
                        <a href="profile.php?id=<?php echo $gig['user_id']; ?>" class="btn btn-outline-primary btn-sm me-1">Profile</a>
                        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'client'): ?>
                            <a href="hire.php?id=<?php echo $gig['id']; ?>" class="btn btn-success btn-sm">Hire Now</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <nav class="mt-5">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php include 'footer.php'; ?>


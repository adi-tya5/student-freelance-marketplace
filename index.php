<?php 
require 'config.php'; 
$page_title = 'Home - Student Freelance Marketplace';
include 'header.php'; 
?>
        <div class="row mb-4">
            <div class="col-md-8">
                <h1>Find Student Freelancers</h1>
                <p class="lead">Hire talented students for coding, design, video editing and more!</p>
            </div>
            <div class="col-md-4">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="register.php" class="btn btn-success btn-lg w-100 mb-2">Start Freelancing</a>
                    <a href="login.php" class="btn btn-outline-primary w-100">Browse Gigs</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search gigs..." value="<?php echo isset($_GET['search']) ? sanitize($_GET['search']) : ''; ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">All Categories</option>
                            <option value="webdev" <?php echo isset($_GET['category']) && $_GET['category']=='webdev' ? 'selected' : ''; ?>>Web Development</option>
                            <option value="design" <?php echo isset($_GET['category']) && $_GET['category']=='design' ? 'selected' : ''; ?>>Design</option>
                            <option value="video" <?php echo isset($_GET['category']) && $_GET['category']=='video' ? 'selected' : ''; ?>>Video Editing</option>
                            <option value="writing" <?php echo isset($_GET['category']) && $_GET['category']=='writing' ? 'selected' : ''; ?>>Writing</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="min_price" class="form-control" placeholder="Min Price" value="<?php echo isset($_GET['min_price']) ? sanitize($_GET['min_price']) : ''; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Search</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Featured Gigs -->
        <h3>Featured Gigs</h3>
        <?php
        $where = [];
        $params = [];
        if (isset($_GET['search']) && !empty($_GET['search'])) {
            $where[] = "(title LIKE ? OR description LIKE ?)";
            $search = '%' . $_GET['search'] . '%';
            $params[] = $search;
            $params[] = $search;
        }
        if (isset($_GET['category']) && !empty($_GET['category'])) {
            $where[] = "category = ?";
            $params[] = $_GET['category'];
        }
        if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
            $where[] = "price >= ?";
            $params[] = $_GET['min_price'];
        }

        $sql = "SELECT g.*, u.name as freelancer_name FROM gigs g JOIN users u ON g.user_id = u.id";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY g.created_at DESC LIMIT 6";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $gigs = $stmt->fetchAll();
        ?>

        <?php if (empty($gigs)): ?>
            <div class="alert alert-info">No gigs found. <a href="gigs.php">View all gigs</a></div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($gigs as $gig): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm gig-card">
                            <?php if ($gig['portfolio_image']): ?>
                                <img src="assets/uploads/<?php echo $gig['portfolio_image']; ?>" class="card-img-top" alt="Portfolio">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo sanitize($gig['title']); ?></h5>
                                <p class="card-text"><?php echo substr(sanitize($gig['description']), 0, 100); ?>...</p>
                                <p class="text-primary fw-bold">$<?php echo number_format($gig['price'], 2); ?></p>
                                <p class="small text-muted mb-1">Category: <?php echo ucfirst(sanitize($gig['category'])); ?></p>
                                <p class="small text-muted mb-2">
                                    <?php if ($gig['avg_rating'] > 0): ?>
                                        ⭐ <?php echo number_format($gig['avg_rating'], 1); ?> (<?php echo rand(1,10); ?> reviews)
                                    <?php endif; ?>
                                </p>
                                <p class="small mb-0">by <?php echo sanitize($gig['freelancer_name']); ?></p>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="gigs.php?search=<?php echo urlencode($gig['title']); ?>" class="btn btn-outline-primary btn-sm me-2">View</a>
                                <?php if (isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'client'): ?>
                                    <a href="hire.php?id=<?php echo $gig['id']; ?>" class="btn btn-success btn-sm">Hire</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

<?php include 'footer.php'; ?>


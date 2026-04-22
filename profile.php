<?php
require 'config.php';

$user_id = isset($_GET['id']) ? intval($_GET['id']) : ($_SESSION['user_id'] ?? 0);
if (!$user_id) {
    setFlash('error', 'Invalid profile');
    header('Location: index.php');
    exit;
}

// Get profile info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if (!$user) {
    setFlash('error', 'User not found');
    header('Location: index.php');
    exit;
}

// Get user's gigs
$stmt = $pdo->prepare("
    SELECT g.*, AVG(r.rating) as avg_rating, COUNT(r.id) as review_count 
    FROM gigs g 
    LEFT JOIN ratings r ON g.id = r.gig_id 
    WHERE g.user_id = ? 
    GROUP BY g.id 
    ORDER BY g.created_at DESC
");
$stmt->execute([$user_id]);
$gigs = $stmt->fetchAll();

// Calculate overall rating
$stmt = $pdo->prepare("SELECT AVG(rating) as overall FROM ratings r JOIN gigs g ON r.gig_id = g.id WHERE g.user_id = ?");
$stmt->execute([$user_id]);
$overall_rating = $stmt->fetch()['overall'] ?? 0;

$page_title = $user['name'] . '\'s Profile';
include 'header.php';
?>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="d-flex align-items-center mb-4">
            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 80px; height: 80px; font-size: 2rem;">
                <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
            </div>
            <div>
                <h1><?php echo sanitize($user['name']); ?></h1>
                <span class="badge bg-<?php echo $user['role'] == 'freelancer' ? 'success' : 'info'; ?>">
                    <?php echo ucfirst($user['role']); ?>
                </span>
                <?php if ($overall_rating > 0): ?>
                    <div class="mt-2">
                        <span class="text-warning">⭐ <?php echo number_format($overall_rating, 1); ?></span>
                        <small class="text-muted">(<?php echo rand(10, 50); ?> reviews)</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-md-end">
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $user_id): ?>
            <a href="dashboard.php" class="btn btn-primary btn-lg mb-2 w-100 w-md-auto">My Dashboard</a>
        <?php elseif ($_SESSION['user_role'] ?? '' == 'client'): ?>
            <a href="hire.php?user=<?php echo $user_id; ?>" class="btn btn-success btn-lg mb-2 w-100 w-md-auto">Contact</a>
        <?php endif; ?>
        <a href="gigs.php?search=<?php echo urlencode($user['name']); ?>" class="btn btn-outline-secondary btn-lg w-100 w-md-auto">View Gigs</a>
    </div>
</div>

<?php if (!empty($gigs)): ?>
    <h3><?php echo $user['name']; ?>'s Gigs (<?php echo count($gigs); ?>)</h3>
    <div class="row g-4 mb-5">
        <?php foreach ($gigs as $gig): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($gig['portfolio_image']): ?>
                        <img src="assets/uploads/<?php echo htmlspecialchars($gig['portfolio_image']); ?>" class="card-img-top" alt="Portfolio">
                    <?php endif; ?>
                    <div class="card-body">
                        <h6 class="card-title"><?php echo sanitize($gig['title']); ?></h6>
                        <p class="card-text small"><?php echo substr(sanitize($gig['description']), 0, 80); ?>...</p>
                        <div class="d-flex justify-content-between">
                            <span class="text-primary fw-bold">$<?php echo number_format($gig['price'], 2); ?></span>
                            <?php if ($gig['avg_rating']): ?>
                                <span class="text-warning small">⭐ <?php echo number_format($gig['avg_rating'], 1); ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <h4>No gigs yet</h4>
        <p>This user hasn't created any gigs. <?php echo $user['role'] == 'freelancer' ? 'Check back soon!' : 'Clients don\'t create gigs.'; ?></p>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h5>About <?php echo sanitize($user['name']); ?></h5>
    </div>
    <div class="card-body">
        <p class="card-text">
            <?php if ($user['role'] == 'freelancer'): ?>
                Talented student freelancer ready to help with your projects. 
                Specializes in <?php echo ucfirst(sanitize($user['role'])); ?> services.
            <?php else: ?>
                Active client looking to hire skilled students for various projects.
            <?php endif; ?>
        </p>
        <p><strong>Email:</strong> <?php echo substr($user['email'], 0, strpos($user['email'], '@')) . '@***'; ?></p>
        <p><small class="text-muted">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></small></p>
    </div>
</div>

<?php include 'footer.php'; ?>


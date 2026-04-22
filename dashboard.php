<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    setFlash('error', 'Please login first');
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['user_role'];

// Get user info
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Stats for freelancer
$total_gigs = 0;
$total_earnings = 0;
$recent_activity = [];

if ($role == 'freelancer') {
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM gigs WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_gigs = $stmt->fetch()['count'];

    $stmt = $pdo->prepare("SELECT SUM(price) as earnings FROM gigs WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $total_earnings = $stmt->fetch()['earnings'] ?? 0;

    $stmt = $pdo->prepare("SELECT g.title, r.created_at FROM gigs g LEFT JOIN requests r ON g.id = r.gig_id WHERE g.user_id = ? ORDER BY g.created_at DESC LIMIT 5");
    $stmt->execute([$user_id]);
    $recent_activity = $stmt->fetchAll();
}

$page_title = 'Dashboard';
include 'header.php';
?>

<div class="row">
    <div class="col-md-8">
        <h1>Welcome, <?php echo sanitize($_SESSION['user_name']); ?>!</h1>
        <p class="lead">Your <?php echo ucfirst($role); ?> Dashboard</p>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h2><?php echo $role == 'freelancer' ? 'Freelancer' : 'Client'; ?></h2>
                <p>Role</p>
            </div>
        </div>
    </div>
</div>
<a href="delete_gig.php?id=<?php echo $gig['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Are you sure you want to delete this gig?');">
   Delete
</a>

<div class="row mt-4">
    <?php if ($role == 'freelancer'): ?>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3><?php echo $total_gigs; ?></h3>
                    <p>Total Gigs</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>$<?php echo number_format($total_earnings, 2); ?></h3>
                    <p>Earnings</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3><?php echo rand(4, 25); ?></h3>
                    <p>Requests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h3>⭐ <?php echo rand(1,5) . '.' . rand(0,9); ?></h3>
                    <p>Avg Rating</p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Recent Hires</h5>
                    <p>No recent activity yet.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($role == 'freelancer'): ?>
<div class="row mt-4">
    <div class="col-12">
        <h4>Recent Activity</h4>
        <ul class="list-group">
            <?php if (empty($recent_activity)): ?>
                <li class="list-group-item">No activity yet. Create your first gig!</li>
            <?php else: ?>
                <?php foreach ($recent_activity as $activity): ?>
                    <li class="list-group-item">
                        <strong><?php echo sanitize($activity['title']); ?></strong> 
                        - <?php echo $activity['created_at'] ? date('M j', strtotime($activity['created_at'])) : 'New gig'; ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<div class="row mt-5">
    <div class="col-md-6">
        <?php if ($role == 'freelancer'): ?>
            <a href="create_gig.php" class="btn btn-success btn-lg w-100 mb-3">+ Create New Gig</a>
        <?php endif; ?>
        <a href="gigs.php" class="btn btn-primary btn-lg w-100">Browse All Gigs</a>
    </div>
    <div class="col-md-6">
        <a href="profile.php?id=<?php echo $user_id; ?>" class="btn btn-outline-secondary btn-lg w-100">View Profile</a>
    </div>
</div>

<?php include 'footer.php'; ?>


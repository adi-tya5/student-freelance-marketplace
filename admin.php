<?php
require 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    setFlash('error', 'Admin access only');
    header('Location: login.php');
    exit;
}

$tab = $_GET['tab'] ?? 'users';
$success = $error = '';

// Handle delete actions
if ($_POST && isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    if ($tab == 'users') {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role != 'admin'");
        if ($stmt->execute([$id])) {
            $success = 'User deleted';
        }
    } elseif ($tab == 'gigs') {
        $stmt = $pdo->prepare("DELETE FROM gigs WHERE id = ?");
        if ($stmt->execute([$id])) {
            $success = 'Gig deleted';
        }
    }
}

$page_title = 'Admin Panel';
include 'header.php';
?>

<div class="d-flex mb-4">
    <h1>Admin Panel</h1>
    <div class="ms-auto">
        <span class="badge bg-success fs-6">Super Admin</span>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="list-group list-group-flush">
            <a href="?tab=users" class="list-group-item list-group-item-action <?php echo $tab=='users' ? 'active' : ''; ?>">Users (<?php echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); ?>)</a>
            <a href="?tab=gigs" class="list-group-item list-group-item-action <?php echo $tab=='gigs' ? 'active' : ''; ?>">Gigs (<?php echo $pdo->query("SELECT COUNT(*) FROM gigs")->fetchColumn(); ?>)</a>
            <a href="?tab=requests" class="list-group-item list-group-item-action <?php echo $tab=='requests' ? 'active' : ''; ?>">Requests (<?php echo $pdo->query("SELECT COUNT(*) FROM requests")->fetchColumn(); ?>)</a>
            <a href="?tab=stats" class="list-group-item list-group-item-action <?php echo $tab=='stats' ? 'active' : ''; ?>">Statistics</a>
        </div>
    </div>
    
    <div class="col-md-9">
        <?php if ($success): ?><div class="alert alert-success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>

        <?php if ($tab == 'users'): ?>
            <h3>Manage Users</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC");
                        while ($user = $stmt->fetch()):
                        ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo sanitize($user['name']); ?></td>
                                <td><?php echo sanitize($user['email']); ?></td>
                                <td><span class="badge bg-<?php echo $user['role']=='freelancer' ? 'success' : 'info'; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                                <td><?php echo date('M j', strtotime($user['created_at'])); ?></td>
                                <td>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete user?')">
                                        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                        <input type="hidden" name="delete" value="1">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab == 'gigs'): ?>
            <h3>Manage Gigs</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Title</th><th>Freelancer</th><th>Price</th><th>Created</th><th>Actions</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT g.*, u.name FROM gigs g JOIN users u ON g.user_id = u.id ORDER BY g.created_at DESC");
                        while ($gig = $stmt->fetch()):
                        ?>
                            <tr>
                                <td><?php echo $gig['id']; ?></td>
                                <td><?php echo substr(sanitize($gig['title']), 0, 30); ?></td>
                                <td><?php echo sanitize($gig['name']); ?></td>
                                <td>$<?php echo $gig['price']; ?></td>
                                <td><?php echo date('M j', strtotime($gig['created_at'])); ?></td>
                                <td>
                                    <a href="../profile.php?id=<?php echo $gig['user_id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                                    <form method="POST" class="d-inline ms-1" onsubmit="return confirm('Delete gig?')">
                                        <input type="hidden" name="id" value="<?php echo $gig['id']; ?>">
                                        <input type="hidden" name="delete" value="1">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab == 'requests'): ?>
            <h3>Hire Requests</h3>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr><th>ID</th><th>Gig</th><th>Client</th><th>Message</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT r.*, g.title FROM requests r JOIN gigs g ON r.gig_id = g.id ORDER BY r.created_at DESC");
                        while ($req = $stmt->fetch()):
                        ?>
                            <tr>
                                <td><?php echo $req['id']; ?></td>
                                <td><?php echo substr(sanitize($req['title']), 0, 30); ?></td>
                                <td><?php echo sanitize($req['client_name']); ?></td>
                                <td><?php echo substr(sanitize($req['message']), 0, 50); ?>...</td>
                                <td><?php echo date('M j H:i', strtotime($req['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php elseif ($tab == 'stats'): ?>
            <h3>Platform Statistics</h3>
            <div class="row">
                <div class="col-md-3">
                    <div class="card text-center bg-primary text-white">
                        <div class="card-body">
                            <h2><?php echo $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); ?></h2>
                            <p>Total Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-success text-white">
                        <div class="card-body">
                            <h2><?php echo $pdo->query("SELECT COUNT(*) FROM gigs")->fetchColumn(); ?></h2>
                            <p>Total Gigs</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-info text-white">
                        <div class="card-body">
                            <h2><?php echo $pdo->query("SELECT COUNT(*) FROM requests")->fetchColumn(); ?></h2>
                            <p>Hire Requests</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center bg-warning text-dark">
                        <div class="card-body">
                            <h2>$<?php echo number_format($pdo->query("SELECT SUM(price) FROM gigs")->fetchColumn() ?: 0, 0); ?></h2>
                            <p>Total Gig Value</p>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>


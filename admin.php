<?php
require_once 'db.php';

// Delete inquiry if requested
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM inquiries WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header("Location: admin.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM inquiries ORDER BY created_at DESC");
$inquiries = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries Dashboard | Algox Technologies</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 font-sans p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900">Algox Technologies — Lead Dashboard</h1>
                <p class="text-slate-500">Customer inquiries submitted via Contact Us page</p>
            </div>
            <a href="index.php" class="bg-slate-900 text-white px-5 py-2.5 rounded-lg font-semibold hover:bg-blue-600 transition">
                Back to Website
            </a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <th class="py-4 px-6">Date</th>
                        <th class="py-4 px-6">Customer</th>
                        <th class="py-4 px-6">Contact Info</th>
                        <th class="py-4 px-6">Product Interest</th>
                        <th class="py-4 px-6">Message</th>
                        <th class="py-4 px-6">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 text-sm">
                    <?php if (empty($inquiries)): ?>
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">No inquiries found yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($inquiries as $row): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-4 px-6 whitespace-nowrap text-slate-500">
                                    <?php echo date('d M Y, h:i A', strtotime($row['created_at'])); ?>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900"><?php echo htmlspecialchars($row['full_name']); ?></div>
                                    <div class="text-xs text-slate-500"><?php echo htmlspecialchars($row['company_name'] ?: 'N/A'); ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <div><?php echo htmlspecialchars($row['email']); ?></div>
                                    <div class="text-slate-500"><?php echo htmlspecialchars($row['phone']); ?></div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                        <?php echo htmlspecialchars($row['product_interest']); ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 max-w-xs">
                                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                                </td>
                                <td class="py-4 px-6">
                                    <a href="admin.php?delete=<?php echo $row['id']; ?>" 
                                       onclick="return confirm('Delete this inquiry?');"
                                       class="text-red-600 hover:underline font-medium">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
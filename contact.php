<?php
require_once 'db.php';

$successMsg = '';
$errorMsg = '';

// Pre-select product from URL query string if available
$selectedProduct = isset($_GET['product']) ? htmlspecialchars($_GET['product']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company_name = trim($_POST['company_name'] ?? '');
    $product_interest = trim($_POST['product_interest'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Basic Server-Side Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($product_interest) || empty($message)) {
        $errorMsg = "Please fill in all required fields marked with (*).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = "Please enter a valid email address.";
    } else {
        try {
            $sql = "INSERT INTO inquiries (full_name, email, phone, company_name, product_interest, message) 
                    VALUES (:full_name, :email, :phone, :company_name, :product_interest, :message)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':full_name'        => $full_name,
                ':email'            => $email,
                ':phone'            => $phone,
                ':company_name'     => $company_name,
                ':product_interest' => $product_interest,
                ':message'          => $message
            ]);

            $successMsg = "Thank you, " . htmlspecialchars($full_name) . "! Your enquiry has been received. Our team will contact you shortly.";
            // Clear form fields on success
            $full_name = $email = $phone = $company_name = $message = '';
            $selectedProduct = '';
        } catch (PDOException $e) {
            $errorMsg = "Something went wrong while submitting your enquiry. Please try again later.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Algox Technologies</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .accent-gradient { background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <div class="w-10 h-10 accent-gradient rounded-lg flex items-center justify-center text-white font-bold text-xl">A</div>
                <span class="text-2xl font-extrabold text-slate-900">Algox<span class="text-blue-600">Tech</span></span>
            </a>
            <a href="index.php" class="text-slate-600 hover:text-blue-600 font-semibold">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Home
            </a>
        </div>
    </nav>

    <!-- Contact Section -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid lg:grid-cols-5 gap-12 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            
            <!-- Left Info Panel -->
            <div class="lg:col-span-2 bg-slate-900 text-white p-10 flex flex-col justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold mb-4">Let's Build Together</h2>
                    <p class="text-slate-300 mb-8 leading-relaxed">
                        Have questions about our Medical POS, Option Trading Simulator, HRMS, or need a custom ERP quote? Fill out the form and an Algox specialist will respond within 24 hours.
                    </p>

                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center text-cyan-400 shrink-0">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Email Us</p>
                                <p class="font-medium">sales@algoxtechnologies.com</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center text-cyan-400 shrink-0">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Call Support</p>
                                <p class="font-medium">+91 98765 43210</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-4">
                            <div class="w-10 h-10 rounded-lg bg-slate-800 flex items-center justify-center text-cyan-400 shrink-0">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400 uppercase font-semibold">Headquarters</p>
                                <p class="font-medium">Sector V, Salt Lake Tech Hub, Kolkata, India</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pt-10 border-t border-slate-800 mt-10">
                    <p class="text-sm text-slate-400">Enterprise SLA & Dedicated Onboarding included with every deployment.</p>
                </div>
            </div>

            <!-- Right Form Panel -->
            <div class="lg:col-span-3 p-10">
                <h3 class="text-2xl font-bold text-slate-900 mb-6">Customer Enquiry Form</h3>

                <?php if ($successMsg): ?>
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-3">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-xl"></i>
                        <span><?php echo $successMsg; ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($errorMsg): ?>
                    <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 flex items-center space-x-3">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-xl"></i>
                        <span><?php echo $errorMsg; ?></span>
                    </div>
                <?php endif; ?>

                <form action="contact.php" method="POST" class="space-y-6">
                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name *</label>
                            <input type="text" name="full_name" required
                                value="<?php echo htmlspecialchars($full_name ?? ''); ?>"
                                placeholder="John Doe"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Work Email *</label>
                            <input type="email" name="email" required
                                value="<?php echo htmlspecialchars($email ?? ''); ?>"
                                placeholder="john@company.com"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number *</label>
                            <input type="tel" name="phone" required
                                value="<?php echo htmlspecialchars($phone ?? ''); ?>"
                                placeholder="+91 98765 00000"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Company / Clinic Name</label>
                            <input type="text" name="company_name"
                                value="<?php echo htmlspecialchars($company_name ?? ''); ?>"
                                placeholder="Optional"
                                class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Product / Service Interested In *</label>
                        <select name="product_interest" required
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
                            <option value="" disabled <?php echo empty($selectedProduct) ? 'selected' : ''; ?>>-- Select a Solution --</option>
                            <option value="Medical POS Billing Software" <?php echo ($selectedProduct === 'Medical POS Billing Software') ? 'selected' : ''; ?>>Medical POS Billing Software</option>
                            <option value="Option Trading Simulator" <?php echo ($selectedProduct === 'Option Trading Simulator') ? 'selected' : ''; ?>>Option Trading Simulator</option>
                            <option value="HRMS Software" <?php echo ($selectedProduct === 'HRMS Software') ? 'selected' : ''; ?>>HRMS Software</option>
                            <option value="Custom Software / ERP" <?php echo ($selectedProduct === 'Custom Software / ERP') ? 'selected' : ''; ?>>Custom Software / Enterprise ERP</option>
                            <option value="General Partnership / Other" <?php echo ($selectedProduct === 'General Partnership / Other') ? 'selected' : ''; ?>>General Partnership / Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Project Details / Message *</label>
                        <textarea name="message" rows="4" required
                            placeholder="Tell us about your team size, requirements, or preferred demo schedule..."
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                    </div>

                    <button type="submit" class="w-full accent-gradient text-white font-bold py-4 rounded-xl shadow-lg hover:opacity-95 transition">
                        Submit Enquiry <i class="fa-solid fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
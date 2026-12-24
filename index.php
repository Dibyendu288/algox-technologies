<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algox Technologies | Enterprise Software & FinTech Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }
        .accent-gradient { background: linear-gradient(90deg, #2563eb 0%, #06b6d4 100%); }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <!-- Navigation -->
    <nav class="bg-white/90 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <a href="index.php" class="flex items-center space-x-2">
                    <div class="w-10 h-10 accent-gradient rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-md">
                        A
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-slate-900">
                        Algox<span class="text-blue-600">Tech</span>
                    </span>
                </a>

                <div class="hidden md:flex space-x-8 font-medium text-slate-600">
                    <a href="#home" class="hover:text-blue-600 transition">Home</a>
                    <a href="#products" class="hover:text-blue-600 transition">Products</a>
                    <a href="#erp" class="hover:text-blue-600 transition">Custom ERP</a>
                    <a href="#about" class="hover:text-blue-600 transition">Why Algox</a>
                </div>

                <div class="flex items-center space-x-4">
                    <a href="contact.php" class="accent-gradient text-white px-5 py-2.5 rounded-lg font-semibold shadow hover:opacity-95 transition">
                        Request Demo
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="gradient-bg text-white py-24 lg:py-32 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <span class="inline-block py-1 px-3 rounded-full bg-blue-500/20 border border-blue-400/30 text-blue-300 text-sm font-semibold mb-6">
                    Next-Gen SaaS & Enterprise Engineering
                </span>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight mb-6">
                    Intelligent Software Built to <span class="text-cyan-400">Scale Your Business.</span>
                </h1>
                <p class="text-lg md:text-xl text-slate-300 mb-10 leading-relaxed">
                    From high-speed Medical POS billing and risk-free Option Trading Simulators to complete HRMS suites and bespoke Enterprise Resource Planning (ERP) systems.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#products" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-bold text-center transition shadow-lg">
                        Explore Products
                    </a>
                    <a href="contact.php" class="bg-slate-800 hover:bg-slate-700 border border-slate-600 text-white px-8 py-4 rounded-lg font-bold text-center transition">
                        Talk to Sales
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Products Section -->
    <section id="products" class="py-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-blue-600 font-bold tracking-wide uppercase text-sm mb-2">Our Flagship Suite</h2>
            <h3 class="text-3xl md:text-4xl font-extrabold text-slate-900 mb-4">Ready-to-Deploy Software Products</h3>
            <p class="text-slate-600 text-lg">Engineered for reliability, speed, and intuitive user experience across healthcare, finance, and human resources.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Product 1: Medical POS -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-xl transition flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Medical POS Billing Software</h4>
                    <p class="text-slate-600 mb-6">
                        Fast, GST-compliant pharmacy and clinic billing system with batch-wise inventory tracking and expiry alerts.
                    </p>
                    <ul class="space-y-3 text-sm text-slate-700 mb-8">
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Barcode & Batch-wise Stock Control</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Automated Near-Expiry & Low-Stock Alerts</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2"></i> Doctor Prescription & Patient History</li>
                        <li><i class="fa-solid fa-check text-emerald-500 mr-2"></i> GST Tax Reports & Supplier Ledger</li>
                    </ul>
                </div>
                <a href="contact.php?product=Medical+POS+Billing+Software" class="block text-center w-full py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-blue-600 transition">
                    Enquire Now
                </a>
            </div>

            <!-- Product 2: Option Trading Simulator -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-xl transition flex flex-col justify-between relative">
                <span class="absolute top-6 right-6 bg-cyan-100 text-cyan-800 text-xs font-bold px-3 py-1 rounded-full">FinTech</span>
                <div>
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">Option Trading Simulator</h4>
                    <p class="text-slate-600 mb-6">
                        Real-time derivatives paper trading and strategy backtesting platform for retail traders, prop desks, and academies.
                    </p>
                    <ul class="space-y-3 text-sm text-slate-700 mb-8">
                        <li><i class="fa-solid fa-check text-blue-500 mr-2"></i> Live Option Chain & Real-Time Greeks</li>
                        <li><i class="fa-solid fa-check text-blue-500 mr-2"></i> Payoff Diagrams & Strategy Builder</li>
                        <li><i class="fa-solid fa-check text-blue-500 mr-2"></i> Historical Tick-by-Tick Backtesting</li>
                        <li><i class="fa-solid fa-check text-blue-500 mr-2"></i> Zero-Risk Virtual Capital Portfoliosbb</li>
                    </ul>
                </div>
                <a href="https://algoxtrading-workstation.onrender.com" class="block text-center w-full py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-blue-600 transition">
                    Enquire Now
                </a>
            </div>

            <!-- Product 3: HRMS Software -->
            <div class="bg-white rounded-2xl p-8 shadow-sm border border-slate-200 hover:shadow-xl transition flex flex-col justify-between">
                <div>
                    <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl mb-6">
                        <i class="fa-solid fa-users-gear"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-slate-900 mb-3">HRMS Software</h4>
                    <p class="text-slate-600 mb-6">
                        End-to-end Human Resource Management System automating attendance, payroll processing, and employee lifecycle.
                    </p>
                    <ul class="space-y-3 text-sm text-slate-700 mb-8">
                        <li><i class="fa-solid fa-check text-purple-500 mr-2"></i> Biometric & Geo-Fenced Attendance</li>
                        <li><i class="fa-solid fa-check text-purple-500 mr-2"></i> One-Click Payroll, TDS, PF & ESI Slips</li>
                        <li><i class="fa-solid fa-check text-purple-500 mr-2"></i> Leave Management & Shift Scheduling</li>
                        <li><i class="fa-solid fa-check text-purple-500 mr-2"></i> KPI Appraisal & Employee Self-Service</li>
                    </ul>
                </div>
                <a href="contact.php?product=HRMS+Software" class="block text-center w-full py-3 rounded-lg bg-slate-900 text-white font-semibold hover:bg-blue-600 transition">
                    Enquire Now
                </a>
            </div>
        </div>
    </section>

    <!-- Custom Software & ERP Section -->
    <section id="erp" class="bg-slate-900 text-white py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-cyan-400 font-bold uppercase tracking-wider text-sm">Bespoke Engineering</span>
                    <h3 class="text-3xl md:text-4xl font-extrabold mt-2 mb-6">Custom Software & Enterprise ERP Solutions</h3>
                    <p class="text-slate-300 text-lg mb-8 leading-relaxed">
                        Off-the-shelf software doesn't fit every workflow. Algox Technologies architects tailored ERP platforms, SaaS applications, and API integrations designed around your exact operational rules.
                    </p>
                    <div class="grid sm:grid-cols-2 gap-6 mb-8">
                        <div class="bg-slate-800/70 p-5 rounded-xl border border-slate-700">
                            <i class="fa-solid fa-cubes text-cyan-400 text-xl mb-2"></i>
                            <h5 class="font-bold text-lg">Modular ERP</h5>
                            <p class="text-sm text-slate-400 mt-1">Supply chain, manufacturing, CRM, and accounting unified under one dashboard.</p>
                        </div>
                        <div class="bg-slate-800/70 p-5 rounded-xl border border-slate-700">
                            <i class="fa-solid fa-cloud-arrow-up text-blue-400 text-xl mb-2"></i>
                            <h5 class="font-bold text-lg">Cloud & API Ready</h5>
                            <p class="text-sm text-slate-400 mt-1">Secure, scalable architectures built with modern web and mobile stacks.</p>
                        </div>
                    </div>
                    <a href="contact.php?product=Custom+Software+%2F+ERP" class="inline-block accent-gradient text-white px-8 py-4 rounded-lg font-bold shadow-lg hover:opacity-95 transition">
                        Discuss Your Custom Project
                    </a>
                </div>
                <div class="bg-slate-800 p-8 rounded-2xl border border-slate-700 shadow-2xl">
                    <h4 class="text-xl font-bold mb-6 border-b border-slate-700 pb-4">Our Development Lifecycle</h4>
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <span class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center font-bold text-sm shrink-0">1</span>
                            <div>
                                <h5 class="font-bold">Workflow Audit & Blueprint</h5>
                                <p class="text-sm text-slate-400">Mapping your business bottlenecks and defining system architecture.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <span class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center font-bold text-sm shrink-0">2</span>
                            <div>
                                <h5 class="font-bold">Agile Prototyping & Engineering</h5>
                                <p class="text-sm text-slate-400">Iterative sprints with transparent demos and clean, documented code.</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <span class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center font-bold text-sm shrink-0">3</span>
                            <div>
                                <h5 class="font-bold">Deployment, Training & SLA Support</h5>
                                <p class="text-sm text-slate-400">Seamless data migration, staff onboarding, and 24/7 technical maintenance.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Algox / CTA -->
    <section id="about" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-blue-600 rounded-3xl p-12 text-white shadow-xl">
            <h3 class="text-3xl md:text-4xl font-extrabold mb-4">Ready to Modernize Your Operations?</h3>
            <p class="text-blue-100 text-lg max-w-2xl mx-auto mb-8">
                Schedule a free consultation or live product walkthrough with our solution architects today.
            </p>
            <a href="contact.php" class="bg-white text-blue-600 px-8 py-4 rounded-xl font-bold shadow hover:bg-slate-100 transition inline-block">
                Contact Algox Technologies
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-950 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex items-center space-x-2">
                <div class="w-8 h-8 accent-gradient rounded flex items-center justify-center text-white font-bold">A</div>
                <span class="text-xl font-bold text-white">Algox Technologies</span>
            </div>
            <p class="text-sm">&copy; <?php echo date("Y"); ?> Algox Technologies. All rights reserved.</p>
            <div class="flex space-x-6 text-sm">
                <a href="index.php" class="hover:text-white">Home</a>
                <a href="contact.php" class="hover:text-white">Contact Us</a>
                <a href="admin.php" class="hover:text-white">Admin Panel</a>
            </div>
        </div>
    </footer>

</body>
</html>

<?php
session_start();

// Initialize data if not set
if (!isset($_SESSION['income'])) {
    $_SESSION['income'] = 0;
}
if (!isset($_SESSION['expenses'])) {
    $_SESSION['expenses'] = [];
}

// Handle Set Income
if (isset($_POST['set_income'])) {
    $_SESSION['income'] = floatval($_POST['income_amount']);
}

// Handle Add Expense
if (isset($_POST['add_expense'])) {
    $title = htmlspecialchars($_POST['expense_title']);
    $amount = floatval($_POST['expense_amount']);
    
    if (!empty($title) && $amount > 0) {
        $_SESSION['expenses'][] = [
            'id' => uniqid(),
            'title' => $title,
            'amount' => $amount,
            'date' => date('d M, Y')
        ];
    }
}

// Handle Delete Expense
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $_SESSION['expenses'] = array_filter($_SESSION['expenses'], function($item) use ($id) {
        return $item['id'] !== $id;
    });
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handle Reset
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Calculations
$total_income = $_SESSION['income'];
$total_expenses = array_sum(array_column($_SESSION['expenses'], 'amount'));
$net_profit = $total_income - $total_expenses;
$profit_margin = ($total_income > 0) ? ($net_profit / $total_income) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinancePro | Compact Edition</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #000000;
        }
        .soft-card {
            background: #ffffff;
            border: 1px solid #000000;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #000000;
            border-radius: 10px;
        }

        /* Print Styles */
        @media print {
            nav, .no-print, footer, .management-controls, .metrics-dashboard {
                display: none !important;
            }
            body {
                background-color: white !important;
                padding: 0;
                margin: 0;
            }
            .printable-ledger {
                border: none !important;
                width: 100% !important;
                position: absolute;
                top: 0;
                left: 0;
            }
            .ledger-header {
                background-color: #f4f4f5 !important;
                -webkit-print-color-adjust: exact;
            }
            .soft-card {
                border: 1px solid #eee !important;
            }
        }
    </style>
</head>
<body class="min-h-screen selection:bg-black selection:text-white">

    <!-- Compact Navigation -->
    <nav class="bg-white sticky top-0 z-50 border-b border-black no-print">
        <div class="max-w-6xl mx-auto px-4 h-14 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-black rounded flex items-center justify-center text-white">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
                <h1 class="text-lg font-extrabold tracking-tight text-black uppercase">FinancePro</h1>
            </div>
            <a href="?reset=1" class="p-2 hover:bg-black hover:text-white rounded transition-all" title="Reset Data">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-4 sm:py-8">
        
        <!-- Compact Metrics Dashboard -->
        <div class="metrics-dashboard grid grid-cols-1 md:grid-cols-3 gap-3 sm:gap-6 mb-6 sm:mb-12">
            <!-- Total Revenue -->
            <div class="soft-card p-4 sm:p-6 rounded-2xl group">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <p class="text-[10px] font-bold text-black uppercase tracking-widest">Revenue</p>
                    <i data-lucide="arrow-up-right" class="w-4 h-4 text-black"></i>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-black">₹<?php echo number_format($total_income, 2); ?></h2>
            </div>

            <!-- Total Expenses -->
            <div class="soft-card p-4 sm:p-6 rounded-2xl group border-l-4 border-l-red-500">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <p class="text-[10px] font-bold text-black uppercase tracking-widest">Expenses</p>
                    <i data-lucide="arrow-down-right" class="w-4 h-4 text-red-500"></i>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-black">₹<?php echo number_format($total_expenses, 2); ?></h2>
            </div>

            <!-- Net Balance -->
            <div class="soft-card p-4 sm:p-6 rounded-2xl border-l-4 <?php echo $net_profit >= 0 ? 'border-l-green-500' : 'border-l-red-500'; ?>">
                <div class="flex items-center justify-between mb-2 sm:mb-4">
                    <p class="text-[10px] font-bold text-black uppercase tracking-widest">Net Balance</p>
                    <span class="text-[10px] font-black border border-black px-2 py-0.5 rounded">
                        <?php echo number_format($profit_margin, 1); ?>% Margin
                    </span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-black">₹<?php echo number_format($net_profit, 2); ?></h2>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-8 items-start">
            
            <!-- Management Controls -->
            <div class="management-controls lg:col-span-4 space-y-4 no-print">
                <!-- Revenue Manager -->
                <div class="soft-card p-5 sm:p-8 rounded-2xl">
                    <div class="flex items-center gap-2 mb-4 text-black">
                        <i data-lucide="landmark" class="w-4 h-4"></i>
                        <h3 class="font-bold text-sm uppercase">Update Sales</h3>
                    </div>
                    <form method="POST" class="space-y-3">
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-black font-bold">₹</span>
                            <input type="number" step="0.01" name="income_amount" value="<?php echo $_SESSION['income']; ?>" 
                                class="w-full bg-white border border-black rounded-lg pl-8 pr-4 py-3 focus:ring-2 focus:ring-black focus:outline-none transition-all font-bold text-lg text-black" 
                                required>
                        </div>
                        <button type="submit" name="set_income" class="w-full bg-black text-white font-bold py-3 rounded-lg transition-all hover:bg-zinc-800 active:scale-95 text-sm uppercase">
                            Set Revenue
                        </button>
                    </form>
                </div>

                <!-- Expense Entry -->
                <div class="soft-card p-5 sm:p-8 rounded-2xl">
                    <div class="flex items-center gap-2 mb-4 text-black">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i>
                        <h3 class="font-bold text-sm uppercase">New Entry</h3>
                    </div>
                    <form method="POST" class="space-y-3">
                        <div>
                            <input type="text" name="expense_title" placeholder="Description" 
                                class="w-full bg-white border border-black rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-black transition-all font-medium text-black text-sm" 
                                required>
                        </div>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-black font-bold">₹</span>
                            <input type="number" step="0.01" name="expense_amount" placeholder="0.00" 
                                class="w-full bg-white border border-black rounded-lg pl-8 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-black transition-all font-bold text-black text-sm" 
                                required>
                        </div>
                        <button type="submit" name="add_expense" class="w-full bg-black text-white font-bold py-3 rounded-lg transition-all hover:bg-zinc-800 active:scale-95 text-sm uppercase">
                            Add Transaction
                        </button>
                    </form>
                </div>
            </div>

            <!-- Ledger -->
            <div class="lg:col-span-8 printable-ledger">
                <div class="soft-card rounded-2xl overflow-hidden flex flex-col h-full min-h-[400px]">
                    <div class="ledger-header p-4 sm:p-6 border-b border-black flex justify-between items-center bg-zinc-50">
                        <h3 class="text-sm font-black text-black uppercase tracking-tight">Ledger History</h3>
                        <div class="flex items-center gap-2">
                            <button onclick="window.print()" class="no-print p-2 hover:bg-black hover:text-white rounded transition-all border border-black" title="Print Ledger">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                            </button>
                            <span class="px-2 py-0.5 border border-black rounded text-[10px] font-bold text-black uppercase">
                                <?php echo count($_SESSION['expenses']); ?> Items
                            </span>
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto custom-scrollbar">
                        <?php if (empty($_SESSION['expenses'])): ?>
                            <div class="h-full flex flex-col items-center justify-center py-12 text-black">
                                <p class="text-xs font-bold uppercase tracking-widest opacity-50 text-center">No Transactions Logged</p>
                            </div>
                        <?php else: ?>
                            <div class="divide-y divide-black/10">
                                <?php foreach (array_reverse($_SESSION['expenses']) as $item): ?>
                                    <div class="flex items-center justify-between p-3 sm:p-5 hover:bg-zinc-50 transition-colors group">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded border border-black flex items-center justify-center text-black">
                                                <i data-lucide="tag" class="w-4 h-4"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-black text-sm"><?php echo $item['title']; ?></p>
                                                <p class="text-[9px] font-bold text-black uppercase opacity-60"><?php echo $item['date']; ?></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <span class="text-sm sm:text-base font-extrabold text-black tabular-nums">-₹<?php echo number_format($item['amount'], 2); ?></span>
                                            <a href="?delete=<?php echo $item['id']; ?>" class="no-print p-1 hover:text-red-500 transition-all">
                                                <i data-lucide="x" class="w-4 h-4"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="p-4 sm:p-6 bg-zinc-100 border-t border-black">
                        <div class="flex flex-wrap justify-between items-center gap-4">
                            <div>
                                <p class="text-[9px] font-black text-black uppercase tracking-widest">Total Outflow</p>
                                <p class="text-lg font-black text-black">₹<?php echo number_format($total_expenses, 2); ?></p>
                            </div>
                            <div class="text-center sm:text-left">
                                <p class="text-[9px] font-black text-black uppercase tracking-widest">Net Balance</p>
                                <p class="text-lg font-black text-black">₹<?php echo number_format($net_profit, 2); ?></p>
                            </div>
                            <div class="text-right">
                                <p class="text-[9px] font-black text-black uppercase tracking-widest">Current Margin</p>
                                <p class="text-lg font-black text-black"><?php echo number_format($profit_margin, 1); ?>%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-6xl mx-auto px-4 py-8 text-center no-print">
        <p class="text-[9px] font-extrabold text-black uppercase tracking-[0.3em]">FinancePro Ledger System &bull; 2024</p>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
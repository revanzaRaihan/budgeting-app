<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Keuangan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #2c3e50;
            --secondary: #ecf0f1;
            --income: #27ae60;
            --expense: #e74c3c;
            --accent: #3498db;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: var(--primary);
        }

        .navbar {
            background: var(--primary);
        }

        .navbar-brand {
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .summary-card {
            border-left: 4px solid;
        }

        .income-card {
            border-left-color: var(--income);
        }

        .expense-card {
            border-left-color: var(--expense);
        }

        .balance-card {
            border-left-color: var(--accent);
        }

        .chart-container {
            height: 250px;
            margin-top: 20px;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: var(--primary);
        }

        .btn-primary {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .btn-success {
            background-color: var(--income);
            border-color: var(--income);
        }

        .btn-danger {
            background-color: var(--expense);
            border-color: var(--expense);
        }

        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }

        .export-buttons {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-wallet2"></i> BudgetTracker
            </a>
        </div>
    </nav>

    <div class="container">
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card summary-card income-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">PEMASUKAN</h6>
                                <h3 class="card-text fw-bold" id="total-income">Rp 0</h3>
                            </div>
                            <i class="bi bi-arrow-up-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card summary-card expense-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">PENGELUARAN</h6>
                                <h3 class="card-text fw-bold" id="total-expense">Rp 0</h3>
                            </div>
                            <i class="bi bi-arrow-down-circle text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card summary-card balance-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="card-title text-muted">SALDO</h6>
                                <h3 class="card-text fw-bold" id="total-balance">Rp 0</h3>
                            </div>
                            <i class="bi bi-wallet2 text-primary" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Distribusi Keuangan</h6>
                        <div class="chart-container">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Trend Bulanan</h6>
                        <div class="chart-container">
                            <canvas id="lineChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Form -->
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-4">Tambah Transaksi</h5>
                <form id="transactionForm">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Tipe</label>
                            <select class="form-select" id="type" required>
                                <option value="income">Pemasukan</option>
                                <option value="expense">Pengeluaran</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Jumlah (Rp)</label>
                            <input type="number" class="form-control" id="amount" placeholder="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" class="form-control" id="description" placeholder="Deskripsi transaksi" required>
                        </div>
                        <div class="col-md-2 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle"></i> Tambah
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Daftar Transaksi</h5>
                    <div class="export-buttons">
                        <button class="btn btn-outline-primary btn-sm" id="exportPDF">
                            <i class="bi bi-file-earmark-pdf"></i> PDF
                        </button>
                        <button class="btn btn-outline-success btn-sm" id="exportExcel">
                            <i class="bi bi-file-earmark-excel"></i> Excel
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Keterangan</th>
                                <th class="text-end">Jumlah</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transactionsTable">
                            <!-- Transactions will be populated here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize data
        let transactions = JSON.parse(localStorage.getItem('transactions')) || [];
        let transactionId = parseInt(localStorage.getItem('transactionId')) || 1;

        // Initialize charts
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        const lineCtx = document.getElementById('lineChart').getContext('2d');

        const pieChart = new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pemasukan', 'Pengeluaran'],
                datasets: [{
                    data: [0, 0],
                    backgroundColor: ['#27ae60', '#e74c3c'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        const lineChart = new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Pemasukan',
                    data: [0, 0, 0, 0, 0, 0],
                    borderColor: '#27ae60',
                    tension: 0.1,
                    fill: false
                }, {
                    label: 'Pengeluaran',
                    data: [0, 0, 0, 0, 0, 0],
                    borderColor: '#e74c3c',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        // Update summary cards
        function updateSummary() {
            const totalIncome = transactions
                .filter(t => t.type === 'income')
                .reduce((sum, t) => sum + parseFloat(t.amount), 0);

            const totalExpense = transactions
                .filter(t => t.type === 'expense')
                .reduce((sum, t) => sum + parseFloat(t.amount), 0);

            const balance = totalIncome - totalExpense;

            document.getElementById('total-income').textContent = `Rp ${totalIncome.toLocaleString()}`;
            document.getElementById('total-expense').textContent = `Rp ${totalExpense.toLocaleString()}`;
            document.getElementById('total-balance').textContent = `Rp ${balance.toLocaleString()}`;

            // Update pie chart
            pieChart.data.datasets[0].data = [totalIncome, totalExpense];
            pieChart.update();
        }

        // Format currency
        function formatCurrency(amount) {
            return `Rp ${parseFloat(amount).toLocaleString()}`;
        }

        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric'
            });
        }

        // Render transactions table
        function renderTransactions() {
            const tableBody = document.getElementById('transactionsTable');
            tableBody.innerHTML = '';

            transactions.forEach((transaction, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${index + 1}</td>
                    <td>${formatDate(transaction.date)}</td>
                    <td>
                        <span class="badge ${transaction.type === 'income' ? 'bg-success' : 'bg-danger'}">
                            ${transaction.type === 'income' ? 'Pemasukan' : 'Pengeluaran'}
                        </span>
                    </td>
                    <td>${transaction.description}</td>
                    <td class="text-end fw-bold ${transaction.type === 'income' ? 'text-success' : 'text-danger'}">
                        ${transaction.type === 'income' ? '+' : '-'} ${formatCurrency(transaction.amount)}
                    </td>
                    <td class="text-center action-buttons">
                        <button class="btn btn-sm btn-outline-primary" onclick="editTransaction(${transaction.id})">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteTransaction(${transaction.id})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Add new transaction
        document.getElementById('transactionForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const type = document.getElementById('type').value;
            const amount = parseFloat(document.getElementById('amount').value);
            const description = document.getElementById('description').value;
            const date = new Date().toISOString();

            const transaction = {
                id: transactionId++,
                type,
                amount,
                description,
                date
            };

            transactions.push(transaction);
            localStorage.setItem('transactions', JSON.stringify(transactions));
            localStorage.setItem('transactionId', transactionId);

            updateSummary();
            renderTransactions();
            this.reset();
        });

        // Edit transaction (placeholder)
        function editTransaction(id) {
            alert('Fitur edit akan tersedia di versi mendatang');
        }

        // Delete transaction
        function deleteTransaction(id) {
            if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                transactions = transactions.filter(t => t.id !== id);
                localStorage.setItem('transactions', JSON.stringify(transactions));
                updateSummary();
                renderTransactions();
            }
        }

        // Export functions (placeholders)
        document.getElementById('exportPDF').addEventListener('click', function() {
            alert('Fitur ekspor PDF akan tersedia di versi mendatang');
        });

        document.getElementById('exportExcel').addEventListener('click', function() {
            alert('Fitur ekspor Excel akan tersedia di versi mendatang');
        });

        // Initialize
        updateSummary();
        renderTransactions();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


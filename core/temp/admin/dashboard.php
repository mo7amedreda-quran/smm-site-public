<?php include 'header.php'; ?>
<style>
/* إعدادات أساسية */
.chart-container {
    width: 80%;
    max-width: 600px;
}

/* الحاوية التي تحتوي على البطاقات */
.container {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    padding: 20px;
    width: auto;
    height:auto;
}

.container hr {
    color: #666;
    border: 1px solid #666;
    width: 90%;
}

/* تصميم البطاقة */
.card {
    background-color: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    padding: 20px;
    width: 100%;
    text-align: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

/* تأثير التمرير على البطاقة */
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.card h2 {
    margin: 0 0 10px;
    font-size: 1.4em;
    color: #333;
}

.card p {
    margin: 5px 0;
    font-size: 1.1em;
    color: #666;
}

.card strong {
    font-weight: bold;
}

.update-channel {
    text-align: center;
    margin: 20px 0;
    padding: 10px;
    background-color: #f0f0f0;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.update-channel p {
    font-size: 1.2em;
    color: #333;
    margin: 0;
}

.update-channel a {
    color: #007bff;
    text-decoration: none;
    font-weight: bold;
}

.update-channel a:hover {
    text-decoration: underline;
}

.buttons-container {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 20px;
}

.buttons-container .button {
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    text-align: center;
    transition: background-color 0.3s;
}

.buttons-container .button:hover {
    background-color: #0056b3;
}

/* التنسيق لمحتوى الصفحة على الأجهزة الصغيرة */


</style>
<div class="container-fluid" align="center">
            <?php if( $success ): ?>
          <div class="alert alert-success "><?php echo $successText; ?></div>
        <?php endif; ?>
           <?php if( $error ): ?>
          <div class="alert alert-danger "><?php echo $errorText; ?></div>
        <?php endif; ?>
       <div class="update-channel" style="text-align: center; margin: 20px 0;">
            <p>تابع تحديثاتنا على: <a href="https://t.me/smmdarkupdates" target="_blank">SMMDARK UPDATES</a></p>
        </div>
  
  <div class="buttons-container">
            <a href="admin/clients" class="button">Users</a>
            <a href="admin/orders" class="button">Orders</a>
            <a href="admin/payments" class="button">Payments</a>
        </div>
  
  <div class="container">
    <div class="card">
        <h2>Users Count</h2>
        <p><strong><?php echo $c_data["cnt"]; ?></strong></p>
    </div>
    
    <div class="card">
        <h2>Users Balance</h2>
        <p><strong><?php echo $c_data["balance"]; ?></strong> $</p>
    </div>
    
    <div class="card">
        <h2>Users Spending</h2>
        <p><strong><?php echo $c_data["spent"]; ?></strong> $</p>
    </div>
    
    <div class="chart-container">
        <canvas id="myPieChart0"></canvas>
    </div>
    
    <hr>
    
    <div class="card">
        <h2>All Orders</h2>
        <p><strong><?php echo $o_data["cnt"]; ?></strong></p>
    </div>
    
    <div class="card">
        <h2>Pending Orders</h2>
        <p><strong><?php echo $o_data["pending"]; ?></strong> </p>
    </div>
    
    <div class="card">
        <h2>InProgress Orders</h2>
        <p><strong><?php echo $o_data["inprogress"]; ?></strong> </p>
    </div>
    
    <div class="card">
        <h2>Processing Orders</h2>
        <p><strong><?php echo $o_data["processing"]; ?></strong></p>
    </div>
    
    <div class="card">
        <h2>Completed Orders</h2>
        <p><strong><?php echo $o_data["completed"]; ?></strong> </p>
    </div>
    
    <div class="card">
        <h2>Partial Orders</h2>
        <p><strong><?php echo $o_data["partial"]; ?></strong> </p>
    </div>
    
    <div class="card">
        <h2>Canceled Orders</h2>
        <p><strong><?php echo $o_data["canceled"]; ?></strong> </p>
    </div>
    
    <div class="chart-container">
        <canvas id="myPieChart"></canvas>
    </div>

    
 </div>

</div>

<!-- إضافة مكتبة Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // إعداد البيانات والمخطط
        const ctx = document.getElementById('myPieChart').getContext('2d');
        const ctx0 = document.getElementById('myPieChart0').getContext('2d');
        const myPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['pending', 'inprogress', 'processing', 'completed', 'partial', 'canceled'],
                datasets: [{
                    label: 'Orders Statistics',
                    data: [<?php echo $o_data["pending"]; ?>, <?php echo $o_data["inprogress"]; ?>, <?php echo $o_data["processing"]; ?>, <?php echo $o_data["completed"]; ?>, <?php echo $o_data["partial"]; ?>, <?php echo $o_data["canceled"]; ?>],
                    backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#ff9f40', '#4bc0c0'],
                    borderColor: ['#fff', '#fff', '#fff', '#fff', '#fff', '#fff'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw + ' orders';
                            }
                        }
                    }
                }
            }
        });
        const myPieChart0 = new Chart(ctx0, {
            type: 'pie',
            data: {
                labels: ['balance', 'spent'],
                datasets: [{
                    label: 'Balance Statistics',
                    data: [<?php echo $c_data["balance"]; ?>, <?php echo $c_data["spent"]; ?>],
                    backgroundColor: ['#ff6384', '#36a2eb', '#cc65fe', '#ffce56', '#ff9f40', '#4bc0c0'],
                    borderColor: ['#fff', '#fff', '#fff', '#fff', '#fff', '#fff'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw + '$';
                            }
                        }
                    }
                }
            }
        });
    </script>
<?php include 'footer.php'; ?>

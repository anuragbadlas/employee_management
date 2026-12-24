<!-- Row 1: 4 KPI Summary Cards -->
            <section class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-icon icon-blue" aria-hidden="true"></div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Employees</div>
                        <div class="kpi-value"><?= $total_employees ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon icon-green" aria-hidden="true"></div>
                    <div class="kpi-info">
                        <div class="kpi-label">Total Department</div>
                        <div class="kpi-value"><?= $total_departments ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon icon-yellow" aria-hidden="true"></div>
                    <div class="kpi-info">
                        <div class="kpi-label">Monthly Pay</div>
                        <div class="kpi-value"><?= htmlspecialchars(number_format($monthly_pay, 2), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                </div>

                <div class="kpi-card">
                    <div class="kpi-icon icon-cyan" aria-hidden="true"></div>
                    <div class="kpi-info">
                        <div class="kpi-label">On Leave Today</div>
                        <div class="kpi-value"><?= $on_leave_today ?></div>
                    </div>
                </div>
            </section>
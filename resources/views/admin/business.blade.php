<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Báo cáo</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin/business.css') }}" />
</head>
<body>
    <div class="admin-dashboard">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">F</div>
                <div>
                    <p class="brand-label">FoodFlow</p>
                    <p class="brand-subtitle">Quản trị</p>
                </div>
            </div>
            <nav class="menu">
                <div class="menu-section">
                    <h2>Tổng quan</h2>
                    <a href="{{ url('/admin') }}" class="menu-link">Dashboard</a>
                </div>
                <div class="menu-section">
                    <h2>Cửa hàng</h2>
                    <a href="{{ url('/admin/menu') }}" class="menu-link">Thực đơn</a>
                    <a href="{{ url('/admin/inventory') }}" class="menu-link">Kho nguyên liệu</a>
                    <a href="{{ url('/admin/tables') }}" class="menu-link">Sơ đồ bàn</a>
                </div>
                <div class="menu-section">
                    <h2>Nhân sự</h2>
                    <a href="{{ url('/admin/personnel') }}" class="menu-link">Nhân viên</a>
                    <a href="{{ url('/admin/schedule') }}" class="menu-link">Lịch ca</a>
                </div>
                <div class="menu-section">
                    <h2>Kinh doanh</h2>
                    <a href="{{ url('/admin/business') }}" class="menu-link active">Báo cáo</a>
                    <a href="{{ url('/admin/promotion') }}" class="menu-link">Khuyến mãi</a>
                    <a class="menu-link">Khách hàng</a>
                </div>
            </nav>
            <div class="profile-card">
                <div class="profile-avatar">NV</div>
                <div>
                    <p class="profile-name">Nguyễn Văn A</p>
                    <p class="profile-role">Chủ quán</p>
                </div>
            </div>
        </aside>

        <main class="workspace">
            <header class="topbar business-topbar">
                <div>
                    <p class="headline">Báo cáo</p>
                    <p class="subhead">Theo dõi doanh thu, hiệu quả khuyến mãi và báo cáo kinh doanh</p>
                </div>
                <div class="topbar-actions business-topbar-actions">
                    <div class="date-picker">
                        <span class="calendar-icon">📅</span>
                        <span>Tháng này: 01/04/2024 - 30/04/2024</span>
                    </div>
                    <button class="button-secondary">Xuất báo cáo</button>
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="icon-button">🔔</button>
                    <div class="avatar-small" style="background-image:url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80');"></div>
                </div>
            </header>

            <section class="business-top-grid">
                <div class="business-main-card report-card">
                    <div class="business-card-label">Doanh thu tổng</div>
                    <div class="business-card-number">4.200.000.000 đ</div>
                    <div class="business-card-subtext positive">↑ 12% so với tháng trước</div>
                    <div class="chart-placeholder revenue-chart">
                        <div class="chart-label">Doanh thu theo tháng</div>
                        <div class="chart-bars">
                            <span class="bar">T1</span>
                            <span class="bar active">T2</span>
                            <span class="bar">T3</span>
                            <span class="bar">T4</span>
                            <span class="bar">T5</span>
                            <span class="bar">T6</span>
                            <span class="bar">T7</span>
                            <span class="bar">T8</span>
                            <span class="bar">T9</span>
                            <span class="bar">T10</span>
                            <span class="bar">T11</span>
                            <span class="bar">T12</span>
                        </div>
                    </div>
                </div>

                <div class="report-insight-card">
                    <div class="report-insight-header">
                        <span>TOP THÁNG</span>
                        <select>
                            <option>Top 5</option>
                        </select>
                    </div>
                    <div class="insight-list">
                        <div><span>1</span><strong>Tháng 7</strong><span>96.5tr</span></div>
                        <div><span>2</span><strong>Tháng 6</strong><span>92.3tr</span></div>
                        <div><span>3</span><strong>Tháng 8</strong><span>88.1tr</span></div>
                        <div class="active-row"><span>4</span><strong>Tháng 4</strong><span>85.6tr</span></div>
                        <div><span>5</span><strong>Tháng 5</strong><span>82.7tr</span></div>
                    </div>
                </div>
            </section>

            <section class="business-middle-grid">
                <div class="report-card">
                    <div class="report-card-title">Doanh thu theo loại menu</div>
                    <div class="chart-donut">
                        <div class="donut-ring"></div>
                        <div class="donut-label">4.2 tỷ</div>
                    </div>
                    <div class="legend-list">
                        <div><span class="legend-dot green"></span>Cà phê <strong>1.89 tỷ</strong></div>
                        <div><span class="legend-dot aqua"></span>Trà <strong>25%</strong></div>
                        <div><span class="legend-dot yellow"></span>Bánh <strong>20%</strong></div>
                        <div><span class="legend-dot gray"></span>Khác <strong>10%</strong></div>
                    </div>
                </div>
                <div class="report-card">
                    <div class="report-card-title">Doanh thu theo món ăn</div>
                    <div class="horizontal-bar-list">
                        <div><span>Cà phê sữa đá</span><strong>680k</strong></div>
                        <div><span>Bạc xỉu</span><strong>528k</strong></div>
                        <div><span>Trà đào</span><strong>450k</strong></div>
                        <div><span>Bánh croissant</span><strong>375k</strong></div>
                        <div><span>Matcha đá xay</span><strong>320k</strong></div>
                    </div>
                </div>
                <div class="report-card">
                    <div class="report-card-title">Doanh thu theo khuyến mãi</div>
                    <div class="chart-donut">
                        <div class="promo-donut-ring"></div>
                        <div class="donut-label">520tr</div>
                    </div>
                    <div class="legend-list">
                        <div><span class="legend-dot purple"></span>Giảm giá 40% <strong>208tr</strong></div>
                        <div><span class="legend-dot orange"></span>Mua 2 tặng 1 <strong>156tr</strong></div>
                        <div><span class="legend-dot info"></span>Combo 20% <strong>104tr</strong></div>
                        <div><span class="legend-dot gray"></span>Khác <strong>52tr</strong></div>
                    </div>
                </div>
                <div class="report-card report-effect-card">
                    <div class="report-card-title">Hiệu quả khuyến mãi</div>
                    <div class="effect-grid">
                        <div>
                            <span class="report-card-value">520tr</span>
                            <p>Doanh thu</p>
                        </div>
                        <div>
                            <span class="report-card-value">1,240</span>
                            <p>Lượt áp dụng</p>
                        </div>
                        <div>
                            <span class="report-card-value">42%</span>
                            <p>Tỷ lệ thành công</p>
                        </div>
                    </div>
                    <div class="promo-detail-list">
                        <div><span>Giảm 20% đồ uống</span><strong>540</strong><span>208tr</span></div>
                        <div><span>Mua 2 tặng 1</span><strong>360</strong><span>156tr</span></div>
                        <div><span>Combo bữa sáng</span><strong>240</strong><span>104tr</span></div>
                        <div><span>Freeship</span><strong>100</strong><span>52tr</span></div>
                    </div>
                </div>
            </section>

            <section class="business-list">
                <div class="list-card">
                    <strong>Báo cáo doanh thu</strong>
                    <p>Theo ngày, tháng, năm, chi nhánh</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo bán hàng</strong>
                    <p>Chi tiết hóa đơn, món bán, thời gian</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo nguyên liệu</strong>
                    <p>Nhập - Xuất - Tồn, hao hụt</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo bàn</strong>
                    <p>Tình trạng bàn, lượt phục vụ, doanh thu</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo nhân viên</strong>
                    <p>Doanh thu, hiệu suất, ca làm</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo ca làm</strong>
                    <p>Chấm công, giờ làm, tăng ca</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo khách hàng</strong>
                    <p>Khách mới, khách thân thiết, tần suất</p>
                </div>
                <div class="list-card">
                    <strong>Báo cáo lợi nhuận</strong>
                    <p>Doanh thu - Chi phí - Lợi nhuận</p>
                </div>
            </section>
        </main>
    </div>
    <script src="{{ asset('js/admin/refresh.js') }}"></script>
</body>
</html>

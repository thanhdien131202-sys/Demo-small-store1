<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow Admin</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
</head>
<body>
    <div class="admin-dashboard">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">
                    <a href="{{ url('/admin') }}" class="menu-link active">F</a>
                </div>
                <div>
                    <p class="brand-label">FoodFlow</p>
                    <p class="brand-subtitle">Quản trị</p>
                </div>
            </div>
            <nav class="menu">
                <div class="menu-section">
                    <h2>Tổng quan</h2>
                    <a href="{{ url('/admin') }}" class="menu-link active">Dashboard</a>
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
                    <a href="{{ url('/admin/business') }}" class="menu-link">Báo cáo</a>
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
            <header class="topbar">
                <div>
                    <p class="headline">Dashboard</p>
                    <p class="subhead">Tổng quan hoạt động cửa hàng</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-new button-refresh">Làm mới</button>
                    <button class="button-theme-toggle" id="theme-toggle" title="Chuyển chế độ sáng/tối">🌙</button>
                </div>
            </header>

            <section class="stats-row">
                <article class="stat-card">
                    <span class="stat-label">Doanh thu hôm nay</span>
                    <strong class="stat-value">4.2tr</strong>
                    <span class="stat-note positive">+12% vs hôm qua</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Số đơn</span>
                    <strong class="stat-value">87</strong>
                    <span class="stat-note positive">+5 đơn</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Giá trị TB/đơn</span>
                    <strong class="stat-value">48k</strong>
                    <span class="stat-note negative">-2k</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Đang phục vụ</span>
                    <strong class="stat-value">6 bàn</strong>
                    <span class="stat-note">3 trống</span>
                </article>
            </section>

            <section class="grid-layout">
                <article class="panel revenue-panel">
                    <div class="panel-title">
                        <span>Doanh thu 7 ngày</span>
                        <a href="#">Chi tiết</a>
                    </div>
                    <div class="chart-bars">
                        <div class="bar"><span>T4</span><div style="height:40%"></div></div>
                        <div class="bar"><span>T5</span><div style="height:55%"></div></div>
                        <div class="bar"><span>T6</span><div style="height:68%"></div></div>
                        <div class="bar"><span>T7</span><div style="height:72%"></div></div>
                        <div class="bar"><span>CN</span><div style="height:80%"></div></div>
                        <div class="bar"><span>T2</span><div style="height:76%"></div></div>
                        <div class="bar active"><span>Hôm nay</span><div style="height:58%"></div></div>
                    </div>
                </article>

                <article class="panel sold-panel">
                    <div class="panel-title">
                        <span>Món bán chạy hôm nay</span>
                        <a href="#">Xem tất cả</a>
                    </div>
                    <table>
                        <thead>
                            <tr><th>Món</th><th>SL</th><th>Doanh thu</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Cà phê sữa đá</td><td>34</td><td>680k</td></tr>
                            <tr><td>Bạc xỉu</td><td>22</td><td>528k</td></tr>
                            <tr><td>Trà đào</td><td>18</td><td>450k</td></tr>
                            <tr><td>Bánh croissant</td><td>15</td><td>375k</td></tr>
                        </tbody>
                    </table>
                </article>

                <article class="panel orders-panel">
                    <div class="panel-title">
                        <span>Đơn gần đây</span>
                        <a href="#">Lịch sử</a>
                    </div>
                    <div class="order-list">
                        <div class="order-row"><span>Bàn 3</span><span>125k</span><span>QR</span><span class="status status-done">Xong</span></div>
                        <div class="order-row"><span>Bàn 7</span><span>89k</span><span>TM</span><span class="status status-pending">Đang làm</span></div>
                        <div class="order-row"><span>Mang về</span><span>55k</span><span>Momo</span><span class="status status-confirm">Bếp xác nhận</span></div>
                        <div class="order-row"><span>Bàn 1</span><span>210k</span><span>CK</span><span class="status status-done">Xong</span></div>
                    </div>
                </article>

                <article class="panel alert-panel">
                    <div class="panel-title"><span>Cảnh báo</span></div>
                    <div class="alert alert-danger">
                        <strong>Cà phê robusta sắp hết</strong>
                        <p>Còn 180g — đủ ~1 ngày</p>
                    </div>
                    <div class="alert alert-warning">
                        <strong>Sữa đặc ngưỡng thấp</strong>
                        <p>Còn 2 hộp</p>
                    </div>
                    <div class="alert alert-success">
                        <strong>Ca sáng kết thúc đúng giờ</strong>
                        <p>Doanh thu ca: 2.1tr</p>
                    </div>
                </article>
            </section>
        </main>
    </div>
    <script src="{{ asset('js/admin/refresh.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Lịch ca</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin/personnel.css') }}" />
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
                    <a href="{{ url('/admin/schedule') }}" class="menu-link active">Lịch ca</a>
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
            <header class="topbar personnel-topbar">
                <div>
                    <p class="headline">Lịch ca</p>
                    <p class="subhead">Xem ca làm việc và phân ca cho nhân viên trong tuần</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="button-primary">+ Phân ca</button>
                    <button class="icon-button">🔔</button>
                    <div class="avatar-small" style="background-image:url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80');"></div>
                </div>
            </header>

            <section class="personnel-stats">
                <article class="stat-card">
                    <span class="stat-label">Ca sáng</span>
                    <strong class="stat-value">07:00 - 11:00</strong>
                    <span class="stat-note">+7 người</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Ca chiều</span>
                    <strong class="stat-value">11:00 - 17:00</strong>
                    <span class="stat-note">+6 người</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Ca tối</span>
                    <strong class="stat-value">17:00 - 22:00</strong>
                    <span class="stat-note">+6 người</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Nghỉ phép</span>
                    <strong class="stat-value">+2</strong>
                    <span class="stat-note">Nghỉ phép</span>
                </article>
            </section>

            <section class="schedule-toolbar">
                <div class="schedule-range">
                    <div class="date-picker">
                        <span class="calendar-icon">📅</span>
                        <span>19 Thg 4, 2024 - 25 Thg 4, 2024</span>
                    </div>
                    <div class="date-picker">
                        <span class="calendar-icon">📅</span>
                        <span>19 Thg 4, 2024 - 25 Thg 4, 2024</span>
                    </div>
                </div>
                <button class="button-secondary">▶</button>
            </section>

            <section class="panel schedule-panel">
                <div class="table-wrapper">
                    <table class="schedule-table">
                        <thead>
                            <tr>
                                <th>Nhân viên</th>
                                <th>Thứ 6<br>19/04</th>
                                <th>Thứ 7<br>20/04</th>
                                <th>CN<br>21/04</th>
                                <th>Thứ 2<br>22/04</th>
                                <th>Thứ 3<br>23/04</th>
                                <th>Thứ 4<br>24/04</th>
                                <th>Thứ 5<br>25/04</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Lê Thị Mai</p>
                                            <p class="employee-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-off">Nghỉ</span></td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-info">Ca tối</span></td>
                                <td><span class="shift-chip shift-time">22:22</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">⋯</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Trần Duy Minh</p>
                                            <p class="employee-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-good">Ca tối</span></td>
                                <td><span class="shift-chip shift-time">22:22</span></td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">⋯</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Nguyễn Văn B</p>
                                            <p class="employee-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-info">Ca tối</span></td>
                                <td><span class="shift-chip shift-time">22:22</span></td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-good">Ca sáng</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">⋯</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Phạm Thu Hằng</p>
                                            <p class="employee-code">Mã: SF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="shift-chip shift-off">Nghỉ phép</span></td>
                                <td><span class="shift-chip shift-off">Nghỉ phép</span></td>
                                <td><span class="shift-chip shift-off">Nghỉ phép</span></td>
                                <td><span class="shift-chip shift-good">Ca chiều</span></td>
                                <td><span class="shift-chip shift-info">Ca tối</span></td>
                                <td><span class="shift-chip shift-time">22:22</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">⋯</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer class="table-footer">
                    <span>Hiển thị 1 - 7 trên tổng số 23 nhân viên</span>
                    <div class="pagination-controls">
                        <button class="page-button">‹</button>
                        <button class="page-button active">1</button>
                        <button class="page-button">2</button>
                        <button class="page-button">›</button>
                    </div>
                </footer>
            </section>
        </main>
    </div>
    <script src="{{ asset('js/admin/refresh.js') }}"></script>
</body>
</html>

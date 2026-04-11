<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Nhân viên</title>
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
                    <a href="{{ url('/admin/personnel') }}" class="menu-link active">Nhân viên</a>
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
            <header class="topbar personnel-topbar">
                <div>
                    <p class="headline">Nhân viên</p>
                    <p class="subhead">Quản lý đội ngũ, ca làm việc và trạng thái hiện tại</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="button-primary">+ Thêm nhân viên</button>
                </div>
            </header>

            <section class="personnel-stats">
                <article class="stat-card">
                    <span class="stat-label">Tổng nhân viên</span>
                    <strong class="stat-value">15</strong>
                    <span class="stat-note">Hiện đang làm việc</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Barista</span>
                    <strong class="stat-value">5</strong>
                    <span class="stat-note">Barista</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Phục vụ</span>
                    <strong class="stat-value">6</strong>
                    <span class="stat-note">Phục vụ</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Bảo vệ + Tạp vụ</span>
                    <strong class="stat-value">4</strong>
                    <span class="stat-note">Bảo vệ + Tạp vụ</span>
                </article>
            </section>

            <section class="personnel-header">
                <div class="personnel-search">
                    <label class="search-field">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Tìm kiếm nhân viên..." />
                    </label>
                </div>
                <div class="personnel-actions">
                    <select>
                        <option>Tất cả vị trí</option>
                        <option>Barista</option>
                        <option>Phục vụ</option>
                        <option>Bảo vệ</option>
                        <option>Tạp vụ</option>
                    </select>
                    <select>
                        <option>Tất cả trạng thái</option>
                        <option>Đang làm</option>
                        <option>Tạm nghỉ</option>
                        <option>Có thể nhận</option>
                    </select>
                    <button class="button-secondary">Lọc</button>
                </div>
            </section>

            <section class="panel employee-table-panel">
                <div class="table-wrapper">
                    <table class="employee-table">
                        <thead>
                            <tr>
                                <th>Nhân viên</th>
                                <th>Chức vụ</th>
                                <th>Ca làm việc</th>
                                <th>Trạng thái</th>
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
                                <td>Barista</td>
                                <td>
                                    <span class="status-pill status-good">Ca sáng</span>
                                    <span class="status-pill status-good">Ca chiều</span>
                                    <span class="status-pill status-info">Ca tối</span>
                                </td>
                                <td><span class="status-pill status-good">Đang làm</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Nguyễn Văn B</p>
                                            <p class="employee-code">Mã: CF002</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Barista</td>
                                <td>
                                    <span class="status-pill status-good">Ca sáng</span>
                                    <span class="status-pill status-good">Ca chiều</span>
                                    <span class="status-pill status-info">Ca tối</span>
                                </td>
                                <td><span class="status-pill status-good">Đang làm</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Trần Duy Minh</p>
                                            <p class="employee-code">Mã: SF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Phục vụ</td>
                                <td>
                                    <span class="status-pill status-good">Ca sáng</span>
                                    <span class="status-pill status-good">Ca chiều</span>
                                    <span class="status-pill status-info">Ca tối</span>
                                </td>
                                <td><span class="status-pill status-good">Đang làm</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="employee-info">
                                        <div class="employee-avatar" style="background-image:url('https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80');"></div>
                                        <div>
                                            <p class="employee-name">Phạm Thu Hằng</p>
                                            <p class="employee-code">Mã: SF002</p>
                                        </div>
                                    </div>
                                </td>
                                <td>Phục vụ</td>
                                <td><span class="status-pill status-good">Có thể nhận</span></td>
                                <td><span class="status-pill status-info">Tạm nghỉ</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer class="table-footer">
                    <span>Hiển thị 1 - 8 trên tổng số 15 nhân viên</span>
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

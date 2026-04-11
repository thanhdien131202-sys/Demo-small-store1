<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Danh sách bàn</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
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
                    <a href="{{ url('/admin/tables') }}" class="menu-link active">Sơ đồ bàn</a>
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
            <header class="topbar inventory-topbar">
                <div>
                    <p class="headline">Danh sách bàn</p>
                    <p class="subhead">Quản lý trạng thái, thuộc tính và đơn của bàn</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="button-primary">Tạo bàn</button>
                </div>
            </header>

            <section class="stats-row">
                <article class="stat-card">
                    <span class="stat-label">Đang phục vụ</span>
                    <strong class="stat-value">6</strong>
                    <span class="stat-note">Loại bàn</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Có thể nhận</span>
                    <strong class="stat-value">14</strong>
                    <span class="stat-note">Quy đổi</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Đang tính tiền</span>
                    <strong class="stat-value">2</strong>
                    <span class="stat-note">Dưới định mức</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Đang dọn dẹp</span>
                    <strong class="stat-value">1</strong>
                    <span class="stat-note">Cần xử lý</span>
                </article>
            </section>

            <section class="inventory-header">
                <div class="filter-row">
                    <label class="search-field">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Tìm kiếm bàn..." />
                    </label>
                    <div class="select-row">
                        <select>
                            <option>Trạng thái: Tất cả</option>
                            <option>Đang phục vụ</option>
                            <option>Đang tính tiền</option>
                            <option>Đang dọn dẹp</option>
                            <option>Có thể nhận</option>
                        </select>
                        <button class="button-secondary">Bộ lọc</button>
                    </div>
                </div>
            </section>

            <section class="panel table-panel">
                <div class="table-wrapper">
                    <table class="inventory-table">
                        <thead>
                            <tr>
                                <th>Bàn</th>
                                <th>Loại</th>
                                <th>Sức chứa</th>
                                <th>Trạng thái</th>
                                <th>Thái đơn</th>
                                <th>Tiền / Thời gian</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 1</p>
                                            <p class="ingredient-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>4</td>
                                <td><span class="status-pill status-good">Đang phục vụ</span></td>
                                <td>QR</td>
                                <td>860k / 42 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 2</p>
                                            <p class="ingredient-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>2</td>
                                <td><span class="status-pill status-good">Đang phục vụ</span></td>
                                <td>QR</td>
                                <td>1,32tr / 1 giờ 5 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1499002238440-2f5e6e79fa14?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 3</p>
                                            <p class="ingredient-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>4</td>
                                <td><span class="status-pill status-good">Đang phục vụ</span></td>
                                <td>QR</td>
                                <td>1,15tr / 54 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 4</p>
                                            <p class="ingredient-code">Mã: ST001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Sữa</span></td>
                                <td>2</td>
                                <td><span class="status-pill status-warning">Đang tính tiền</span></td>
                                <td>TM</td>
                                <td>760k / 1 giờ 10 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 5</p>
                                            <p class="ingredient-code">Mã: TR001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Trà</span></td>
                                <td>4</td>
                                <td><span class="status-pill status-good">Có thể nhận</span></td>
                                <td>-</td>
                                <td>-</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1499002238440-2f5e6e79fa14?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 6</p>
                                            <p class="ingredient-code">Mã: DU001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>6</td>
                                <td><span class="status-pill status-expired">Đang dọn dẹp</span></td>
                                <td>-</td>
                                <td>30 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1519710164239-da123dc03ef4?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Mang về</p>
                                            <p class="ingredient-code">Mã: MA001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>-</td>
                                <td><span class="status-pill status-good">Đang phục vụ</span></td>
                                <td>Momo</td>
                                <td>95k / 30 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1512058564366-c9e8f52aa760?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bàn 8</p>
                                            <p class="ingredient-code">Mã: VA001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Sữa</span></td>
                                <td>2</td>
                                <td><span class="status-pill status-warning">Đang tính tiền</span></td>
                                <td>CK</td>
                                <td>210k / 20 phút</td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <footer class="table-footer">
                    <span>Hiển thị 1 - 8 trên tổng số 20 bàn</span>
                    <div class="pagination-controls">
                        <button class="page-button">‹</button>
                        <button class="page-button active">1</button>
                        <button class="page-button">2</button>
                        <button class="page-button">3</button>
                        <button class="page-button">›</button>
                    </div>
                </footer>
            </section>
        </main>
    </div>
    <script src="{{ asset('js/admin/refresh.js') }}"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Kho nguyên liệu</title>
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
                    <a href="{{ url('/admin/inventory') }}" class="menu-link active">Kho nguyên liệu</a>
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
            <header class="topbar inventory-topbar">
                <div>
                    <p class="headline">Kho nguyên liệu</p>
                    <p class="subhead">Quản lý tồn kho, hạn dùng và tình trạng nguyên liệu</p>
                </div>
                <div class="topbar-actions">
                    <button class="button-secondary button-refresh">Làm mới</button>
                    <button class="button-secondary">Xuất kho</button>
                    <button class="button-primary">+ Nhập hàng</button>
                </div>
            </header>

            <section class="stats-row">
                <article class="stat-card">
                    <span class="stat-label">Tổng số nguyên liệu</span>
                    <strong class="stat-value">120</strong>
                    <span class="stat-note">Loại nguyên liệu</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Tổng tồn kho</span>
                    <strong class="stat-value">1,248 kg</strong>
                    <span class="stat-note">Quy đổi</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Sắp hết hàng</span>
                    <strong class="stat-value">8</strong>
                    <span class="stat-note">Dưới định mức</span>
                </article>
                <article class="stat-card">
                    <span class="stat-label">Hết hạn</span>
                    <strong class="stat-value">3</strong>
                    <span class="stat-note">Cần xử lý</span>
                </article>
            </section>

            <section class="inventory-header">
                <div class="filter-row">
                    <label class="search-field">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Tìm kiếm nguyên liệu..." />
                    </label>
                    <div class="select-row">
                        <select>
                            <option>Danh mục: Tất cả</option>
                            <option>Cà phê</option>
                            <option>Sữa</option>
                            <option>Trà</option>
                            <option>Gia vị</option>
                        </select>
                        <select>
                            <option>Trạng thái: Tất cả</option>
                            <option>Đủ hàng</option>
                            <option>Sắp hết</option>
                            <option>Hết hạn</option>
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
                                <th>Nguyên liệu</th>
                                <th>Danh mục</th>
                                <th>ĐVT</th>
                                <th>Tồn kho</th>
                                <th>Định mức</th>
                                <th>HSD</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Cà phê Robusta</p>
                                            <p class="ingredient-code">Mã: CF001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Cà phê</span></td>
                                <td>kg</td>
                                <td class="stock-ok">12.5</td>
                                <td>5.0</td>
                                <td>30/06/2024</td>
                                <td><span class="status-pill status-good">Đủ hàng</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Sữa đặc</p>
                                            <p class="ingredient-code">Mã: SD001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Sữa</span></td>
                                <td>lon</td>
                                <td class="stock-ok">24</td>
                                <td>10</td>
                                <td>15/08/2024</td>
                                <td><span class="status-pill status-good">Đủ hàng</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1598514983600-2d318c6c2621?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Sữa tươi</p>
                                            <p class="ingredient-code">Mã: ST001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Sữa</span></td>
                                <td>lít</td>
                                <td class="stock-low">18</td>
                                <td>20</td>
                                <td>10/05/2024</td>
                                <td><span class="status-pill status-warning">Sắp hết</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1506806732259-39c2d0268443?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Trà đen</p>
                                            <p class="ingredient-code">Mã: TR001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Trà</span></td>
                                <td>kg</td>
                                <td class="stock-low">2.1</td>
                                <td>5</td>
                                <td>20/04/2024</td>
                                <td><span class="status-pill status-warning">Sắp hết</span></td>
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
                                            <p class="ingredient-name">Đường cát</p>
                                            <p class="ingredient-code">Mã: DU001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Gia vị</span></td>
                                <td>kg</td>
                                <td class="stock-ok">50</td>
                                <td>10</td>
                                <td>31/12/2025</td>
                                <td><span class="status-pill status-good">Đủ hàng</span></td>
                                <td class="actions-cell">
                                    <button class="icon-button">👁️</button>
                                    <button class="icon-button">✏️</button>
                                    <button class="icon-button">⋮</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="ingredient-cell">
                                        <div class="ingredient-image" style="background-image:url('https://images.unsplash.com/photo-1518441902112-50f15aa4ae0f?auto=format&fit=crop&w=900&q=80');"></div>
                                        <div>
                                            <p class="ingredient-name">Bột matcha</p>
                                            <p class="ingredient-code">Mã: MA001</p>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-category small">Bột</span></td>
                                <td>kg</td>
                                <td class="stock-low">0.5</td>
                                <td>1</td>
                                <td>05/04/2024</td>
                                <td><span class="status-pill status-expired">Hết hạn</span></td>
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
                    <span>Hiển thị 1 - 8 trên tổng số 120 nguyên liệu</span>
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
</body>
</html>

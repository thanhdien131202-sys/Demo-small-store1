# Hướng dẫn liên kết views admin của FoodFlow

Tài liệu này ghi lại các bước chi tiết để kết nối các view admin trong dự án FoodFlow Laravel:
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/menu.blade.php`
- `resources/views/admin/inventory.blade.php`
- `resources/views/admin/tables.blade.php`

## 1. Tạo view Blade

1. Tạo file `resources/views/admin/dashboard.blade.php`.
   - File này chứa trang dashboard admin.
   - Nó bao gồm sidebar và nội dung `Dashboard`.
2. Tạo file `resources/views/admin/menu.blade.php`.
   - File này chứa trang Thực đơn admin.
   - Nó nên dùng cùng layout sidebar và cấu trúc liên kết giống dashboard.
3. Tạo file `resources/views/admin/inventory.blade.php`.
   - File này chứa trang Kho nguyên liệu.
   - Nó nên dùng cùng layout sidebar và CSS chung với các trang admin khác.
4. Tạo file `resources/views/admin/tables.blade.php`.
   - File này chứa trang Danh sách bàn.
   - Nó dùng chung CSS admin và sidebar giống các trang khác.
## 2. Tạo file CSS dùng chung

1. Tạo file `public/css/admin/dashboard.css`.
   - Dùng chung stylesheet này cho tất cả các trang admin.
2. Trong mỗi file Blade, tham chiếu stylesheet trong phần `<head>`:

```html
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
```

## 3. Định nghĩa route

Chỉnh sửa `routes/web.php` và thêm bốn route:

```php
Route::get('/admin', function () {
    return view('admin.dashboard');
});

Route::get('/admin/menu', function () {
    return view('admin.menu');
});

Route::get('/admin/inventory', function () {
    return view('admin.inventory');
});

Route::get('/admin/tables', function () {
    return view('admin.tables');
});
```

## 4. Thêm liên kết menu trong sidebar

Trong `resources/views/admin/dashboard.blade.php`, `resources/views/admin/menu.blade.php`, `resources/views/admin/inventory.blade.php` và `resources/views/admin/tables.blade.php`, cập nhật liên kết "Thực đơn", "Kho nguyên liệu" và "Sơ đồ bàn":

```html
<a href="{{ url('/admin/menu') }}" class="menu-link">Thực đơn</a>
<a href="{{ url('/admin/inventory') }}" class="menu-link">Kho nguyên liệu</a>
<a href="{{ url('/admin/tables') }}" class="menu-link">Sơ đồ bàn</a>
```

Điều này giúp các nút sidebar điều hướng tới đúng trang mong muốn.

## 5. Thiết lập trạng thái active đúng

Gán class `active` cho link đang nằm trên trang hiện tại:

- Trong `dashboard.blade.php`:
  ```html
  <a href="{{ url('/admin') }}" class="menu-link active">Dashboard</a>
  ```
- Trong `menu.blade.php`:
  ```html
  <a href="{{ url('/admin/menu') }}" class="menu-link active">Thực đơn</a>
  ```
- Trong `inventory.blade.php`:
  ```html
  <a href="{{ url('/admin/inventory') }}" class="menu-link active">Kho nguyên liệu</a>
  ```
- Trong `tables.blade.php`:
  ```html
  <a href="{{ url('/admin/tables') }}" class="menu-link active">Sơ đồ bàn</a>
  ```

## 6. Thêm nút Làm mới và Chuyển chế độ sáng/tối

### Nút Làm mới
- Thêm nút "Làm mới" trên mỗi trang admin để reload dữ liệu.
- Nút này có class `button-refresh` và được gắn sự kiện click để `window.location.reload()`.

### Nút Chuyển chế độ sáng/tối
- Chỉ có trên trang dashboard, nút với icon 🌙/☀️ để toggle theme.
- Khi bấm, toàn bộ trang admin sẽ chuyển sang dark mode.
- Trạng thái được lưu trong localStorage để áp dụng trên tất cả trang.

### JavaScript dùng chung
Tạo file `public/js/admin/refresh.js` và include vào cuối mỗi trang admin:

```html
<script src="{{ asset('js/admin/refresh.js') }}"></script>
```

File này xử lý:
- Sự kiện click cho nút refresh.
- Toggle theme và lưu trạng thái.
- Áp dụng theme đã lưu khi load trang.

### CSS cho Dark Mode
Trong `public/css/admin/dashboard.css`, thêm styles cho class `.dark-mode`:
- Background chuyển từ #f4f3ef sang #1a1a1a.
- Text từ #1b1b18 sang #e0e0e0.
- Các component như panel, button, table được điều chỉnh màu cho dark mode.

## 7. Kiểm tra kết quả

Mở trình duyệt và truy cập:
- `http://localhost/admin`
- `http://localhost/admin/menu`

Nhấn vào liên kết "Thực đơn" trong sidebar để xác nhận trang menu được tải.

## Tổng kết

Luồng kết nối như sau:
1. Người dùng nhấp `<a href="{{ url('/admin/menu') }}">Thực đơn</a>`.
2. Laravel nhận request tại `/admin/menu`.
3. `routes/web.php` trả về `view('admin.menu')`.
4. Trình duyệt hiển thị `resources/views/admin/menu.blade.php`.
5. Trang tải CSS chung từ `public/css/admin/dashboard.css`.

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>FoodFlow - Khuyến mãi</title>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin/promotion.css') }}" />
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <h2>FoodFlow</h2>
    <ul>
      <li>Dashboard</li>
      <li>Thực đơn</li>
      <li>Kho nguyên liệu</li>
      <li>Sơ đồ bàn</li>
      <li>Nhân viên</li>
      <li class="active">Khuyến mãi</li>
    </ul>
  </aside>

  <main class="main">
    <div class="header">
      <h1>Khuyến mãi</h1>
      <button class="btn">+ Tạo khuyến mãi</button>
    </div>

    <div class="filters">
      <input type="text" placeholder="Tìm kiếm...">
      <select>
        <option>Tất cả trạng thái</option>
      </select>
    </div>

    <div class="content">
      <div class="table">
        <div class="row header-row">
          <span>#</span>
          <span>Chương trình</span>
          <span>Thời gian</span>
          <span>Sử dụng</span>
          <span>Doanh thu</span>
        </div>

        <div class="row">
          <span>1</span>
          <span>Giảm 20% đồ uống</span>
          <span>01/04 - 30/04</span>
          <span>540</span>
          <span class="green">208tr</span>
        </div>

        <div class="row">
          <span>2</span>
          <span>Mua 2 tặng 1</span>
          <span>01/04 - 30/04</span>
          <span>340</span>
          <span class="green">156tr</span>
        </div>
      </div>

      <div class="top">
        <h3>Top KM</h3>
        <ul>
</body>
</html>

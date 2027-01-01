<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách đồ thất lạc - TVU</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f3f6f4;
            color: #333;
        }

        /* HEADER TVU */
        header {
            background: #087b46;
            color: white;
            padding: 15px 8%;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 18px;
            text-decoration: none;
            color: white;
            width: fit-content;
        }

        .header-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            background: white;
            padding: 5px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .header-text h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .header-text p {
            font-size: 14px;
        }

        .container {
            max-width: 1100px;
            margin: 35px auto;
            padding: 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        h1 {
            color: #087b46;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
        }

        .btn {
            display: inline-block;
            padding: 12px 18px;
            background: #087b46;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background: #056337;
        }

        .success {
            background: #d9f5e4;
            color: #087b46;
            padding: 15px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        /* TÌM KIẾM VÀ BỘ LỌC */
        .filter-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .filter-box h3 {
            color: #087b46;
            margin-bottom: 15px;
        }

        .filter-form {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto auto;
            gap: 10px;
        }

        .filter-form input,
        .filter-form select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: #087b46;
        }

        .reset-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            background: #e8eeea;
            color: #333;
            text-decoration: none;
            border-radius: 6px;
        }

        /* DANH SÁCH BÀI ĐĂNG */
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .post-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .post-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            background: #e8eeea;
        }

        .no-image {
            height: 190px;
            background: #e8eeea;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #777;
        }

        .post-content {
            padding: 18px;
        }

        .type {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .lost {
            background: #ffe4e4;
            color: #c62828;
        }

        .found {
            background: #dff5e7;
            color: #087b46;
        }

        .post-content h3 {
            margin-bottom: 12px;
            color: #333;
            overflow-wrap: anywhere;
        }

        .post-content p {
            color: #666;
            font-size: 14px;
            margin-bottom: 9px;
            line-height: 1.5;
        }

        .detail-btn {
            display: block;
            width: 100%;
            text-align: center;
            margin-top: 15px;
            padding: 12px;
            background: #087b46;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .detail-btn:hover {
            background: #056337;
        }

        /* NÚT BÁO ĐÃ NHẶT ĐƯỢC ĐỒ */
        .report-found-btn {
            background: #e67e22;
        }

        .report-found-btn:hover {
            background: #ca6b16;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 10px;
            color: #777;
        }

        .pagination {
            margin-top: 25px;
        }

        @media (max-width: 900px) {
            .filter-form {
                grid-template-columns: 1fr 1fr;
            }

            .grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 550px) {
            header {
                padding: 12px 5%;
            }

            .header-logo {
                width: 58px;
                height: 58px;
            }

            .header-text h2 {
                font-size: 16px;
            }

            .header-text p {
                font-size: 12px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- HEADER CÓ LOGO TRƯỜNG -->
<header>
    <a href="/" class="header-brand">

        <img
            src="<?php echo e(asset('images/logo-tvu.png')); ?>"
            alt="Logo Đại học Trà Vinh"
            class="header-logo"
        >

        <div class="header-text">
            <h2>TVU - HỆ THỐNG TÌM ĐỒ THẤT LẠC</h2>
            <p>ĐẠI HỌC TRÀ VINH</p>
        </div>

    </a>
</header>

<div class="container">

    <div class="top">
        <div>
            <h1>Danh sách đồ thất lạc</h1>
            <p class="subtitle">
                Cùng hỗ trợ tìm lại những món đồ bị thất lạc tại trường.
            </p>
        </div>

        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('posts.create')); ?>" class="btn">
                + Đăng tin mới
            </a>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>" class="btn">
                Đăng nhập để đăng tin
            </a>
        <?php endif; ?>
    </div>

    <?php if(session('success')): ?>
        <div class="success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <!-- TÌM KIẾM VÀ LỌC -->
    <div class="filter-box">

        <h3>Tìm kiếm đồ thất lạc</h3>

        <form action="<?php echo e(route('posts.index')); ?>"
              method="GET"
              class="filter-form">

            <input
                type="text"
                name="q"
                value="<?php echo e(request('q')); ?>"
                placeholder="Nhập tên đồ vật, mô tả hoặc địa điểm..."
            >

            <select name="category_id">
                <option value="">Tất cả danh mục</option>

                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>"
                        <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>>
                        <?php echo e($category->name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <select name="type">
                <option value="">Tất cả loại tin</option>

                <option value="lost"
                    <?php echo e(request('type') == 'lost' ? 'selected' : ''); ?>>
                    Mất đồ
                </option>

                <option value="found"
                    <?php echo e(request('type') == 'found' ? 'selected' : ''); ?>>
                    Nhặt được
                </option>
            </select>

            <button type="submit" class="btn">
                Tìm kiếm
            </button>

            <a href="<?php echo e(route('posts.index')); ?>" class="reset-btn">
                Xóa lọc
            </a>

        </form>

    </div>

    <!-- DANH SÁCH BÀI ĐĂNG -->
    <?php if($posts->count() > 0): ?>

        <div class="grid">

            <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                <div class="post-card">

                    <?php if($post->image): ?>
                        <img src="<?php echo e(asset('storage/' . $post->image)); ?>"
                             alt="Hình ảnh món đồ">
                    <?php else: ?>
                        <div class="no-image">
                            Chưa có hình ảnh
                        </div>
                    <?php endif; ?>

                    <div class="post-content">

                        <?php if($post->type == 'lost'): ?>
                            <span class="type lost">
                                ĐANG TÌM ĐỒ MẤT
                            </span>
                        <?php else: ?>
                            <span class="type found">
                                ĐÃ NHẶT ĐƯỢC ĐỒ
                            </span>
                        <?php endif; ?>

                        <h3><?php echo e($post->title); ?></h3>

                        <p>
                            <strong>Danh mục:</strong>
                            <?php echo e($post->category->name ?? 'Chưa phân loại'); ?>

                        </p>

                        <p>
                            <strong>Địa điểm:</strong>
                            <?php echo e($post->location); ?>

                        </p>

                        <p>
                            <strong>Ngày:</strong>
                            <?php echo e($post->event_date
                                ? \Carbon\Carbon::parse($post->event_date)->format('d/m/Y')
                                : 'Chưa cập nhật'); ?>

                        </p>

                        <p>
                            <strong>Người đăng:</strong>
                            <?php echo e($post->user->name ?? 'Không xác định'); ?>

                        </p>

                        <p>
                            <?php echo e(\Illuminate\Support\Str::limit($post->description, 100)); ?>

                        </p>

                        <a href="<?php echo e(route('posts.show', $post->id)); ?>"
                           class="detail-btn">
                            XEM CHI TIẾT
                        </a>

                        
                        <?php if($post->type == 'lost' && $post->status == 'approved'): ?>
                            <?php if(auth()->guard()->check()): ?>
                                <?php if(auth()->id() != $post->user_id): ?>
                                    <a href="<?php echo e(route('recovery.return.create', $post->id)); ?>"
                                       class="detail-btn report-found-btn">
                                        TÔI ĐÃ NHẶT ĐƯỢC ĐỒ NÀY
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="<?php echo e(route('login')); ?>"
                                   class="detail-btn report-found-btn">
                                    ĐĂNG NHẬP ĐỂ LIÊN HỆ
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

        <div class="pagination">
            <?php echo e($posts->links()); ?>

        </div>

    <?php else: ?>

        <div class="empty">
            <h3>Không tìm thấy bài đăng phù hợp</h3>

            <p style="margin-top:10px;">
                Hãy thử thay đổi từ khóa hoặc bộ lọc tìm kiếm.
            </p>
        </div>

    <?php endif; ?>

    <div style="margin-top:25px;">
        <a href="/" class="btn">← Quay lại trang chủ</a>
    </div>

</div>

</body>
</html>
<?php /**PATH C:\laragon\www\thatlac\resources\views/posts/index.blade.php ENDPATH**/ ?>
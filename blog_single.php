<?php 
require_once 'config.php';
$db = \App\Database::getInstance();
$slug = $_GET['slug'] ?? '';
$blog = null;

if ($slug) {
    $stmt = $db->prepare("SELECT * FROM blogs WHERE slug = ?");
    $stmt->execute([$slug]);
    $blog = $stmt->fetch();
}

if (!$blog) {
    header("Location: blog.php");
    exit;
}

$page_title = htmlspecialchars($blog['title']) . " - Acharya Rajeev Kaushik";
$current_page = "blog";
$page_class = "as_blogsingle_page";
include 'header.php'; 
?>
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Blog Detail</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li><a href="blog.php">Blog</a></li>
                    <li><?php echo htmlspecialchars($blog['title']); ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_blog_wrapper as_padderBottom90 as_padderTop80">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                <div class="as_blog_box as_blog_single">
                    <div class="as_blog_img">
                        <img src="<?php echo htmlspecialchars($blog['image'] ?? 'assets/images/blog_single1.jpg'); ?>" alt="" class="img-responsive">
                    </div>
                    <div class="as_blog_detail">
                        <ul>
                            <li><a href="javascript:;"><img src="assets/images/svg/user2.svg" alt="">By - <?php echo htmlspecialchars($blog['author']); ?></a></li>
                            <li><a href="javascript:;"><img src="assets/images/svg/calendar.svg" alt=""><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></a></li>
                        </ul>
                        <h4 class="as_subheading"><?php echo htmlspecialchars($blog['title']); ?></h4>
                        
                        <div class="as_blog_content as_font14">
                            <?php echo $blog['content']; ?>
                        </div>

                        <blockquote class="as_blockquote">
                            "Astrology is not about predicting a fixed future, but about understanding the cosmic weather so you can prepare your umbrella." - Acharya Rajeev Kaushik
                        </blockquote>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                <div class="as_shop_sidebar">
                    <div class="as_widget as_category_widget">
                        <h3 class="as_widget_title">Categories</h3>
                        <ul>
                            <li><a href="javascript:;">Zodiac Insights</a></li>
                            <li><a href="javascript:;">Vastu Shastra</a></li>
                            <li><a href="javascript:;">Marriage Astrology</a></li>
                        </ul>
                    </div>
                    
                    <?php
                    $recent_posts = $db->query("SELECT * FROM blogs WHERE slug != '$slug' ORDER BY created_at DESC LIMIT 3")->fetchAll();
                    if ($recent_posts):
                    ?>
                    <div class="as_widget as_product_widget as_post_widget">
                        <h3 class="as_widget_title">Recent Posts</h3>
                        <ul>
                            <?php foreach ($recent_posts as $post): ?>
                            <li class="as_product">
                                <a href="blog_single.php?slug=<?php echo $post['slug']; ?>">
                                    <span class="as_productimg"><img src="<?php echo htmlspecialchars($post['image'] ?? 'assets/images/post1.jpg'); ?>" alt="" style="width: 70px; height: 70px; object-fit: cover;"></span>
                                    <span class="as_product_detail">
                                        <span><img src="assets/images/svg/calendar.svg" alt=""> <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
                                        <span style="display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;"><?php echo htmlspecialchars($post['title']); ?></span>
                                    </span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

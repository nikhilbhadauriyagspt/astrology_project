<?php 
require_once 'config.php';
$db = \App\Database::getInstance();
$blogs = $db->query("SELECT * FROM blogs ORDER BY created_at DESC")->fetchAll();

$page_title = "Latest Astrological Insights - Blog | Acharya Rajeev Kaushik";
$current_page = "blog";
$page_class = "as_blog_page";
include 'header.php'; 
?>
<section class="as_breadcrum_wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1>Latest Articles</h1> 
                <ul class="breadcrumb"> 
                    <li><a href="index.php">Home</a></li>
                    <li>Blog</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="as_blog_wrapper as_padderTop80 as_padderBottom80">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-12 col-xs-12">
                <div class="row">
                    <?php if ($blogs): ?>
                        <?php foreach ($blogs as $blog): ?>
                            <div class="col-lg-12 col-md-12">
                                <div class="as_blog_box">
                                    <div class="as_blog_img">
                                        <a href="blog_single.php?slug=<?php echo $blog['slug']; ?>"><img src="<?php echo htmlspecialchars($blog['image'] ?? 'assets/images/blog1.jpg'); ?>" alt="" class="img-responsive"></a>
                                        <span class="as_btn"><?php echo date('M d, Y', strtotime($blog['created_at'])); ?></span>
                                    </div>
                                    <div class="as_blog_detail">
                                        <ul>
                                            <li><a href="javascript:;"><img src="assets/images/svg/user2.svg" alt="">By - <?php echo htmlspecialchars($blog['author']); ?></a></li>
                                            <li><a href="javascript:;"><img src="assets/images/svg/tag.svg" alt=""><?php echo htmlspecialchars($blog['category']); ?></a></li>
                                        </ul>
                                        <h4 class="as_subheading"><a href="blog_single.php?slug=<?php echo $blog['slug']; ?>"><?php echo htmlspecialchars($blog['title']); ?></a></h4>
                                        <p class="as_font14"><?php echo substr(strip_tags($blog['content']), 0, 200); ?>...</p>
                                        <a href="blog_single.php?slug=<?php echo $blog['slug']; ?>" class="as_link">Read More</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-lg-12">
                            <p class="text-center">No blog posts found yet. Check back soon!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4 col-sm-12 col-xs-12">
                <div class="as_shop_sidebar">
                    <div class="as_widget as_search_widget">
                        <input type="text" name="" class="form-control" placeholder="Search Articles..."/>
                        <span><img src="assets/images/svg/search.svg" alt=""></span>
                    </div>
                    <div class="as_widget as_category_widget">
                        <h3 class="as_widget_title">Categories</h3>
                        <ul>
                            <li><a href="javascript:;">Zodiac Insights</a></li>
                            <li><a href="javascript:;">Vastu Shastra</a></li>
                            <li><a href="javascript:;">Marriage Astrology</a></li>
                            <li><a href="javascript:;">Career Guidance</a></li>
                            <li><a href="javascript:;">Gemstones</a></li>
                        </ul>
                    </div>
                    <div class="as_widget as_product_widget as_post_widget">
                        <h3 class="as_widget_title">Recent Posts</h3>
                        <ul>
                            <?php 
                            $recent = array_slice($blogs, 0, 3);
                            foreach ($recent as $post): ?>
                                <li class="as_product">
                                    <a href="blog_single.php?slug=<?php echo $post['post_slug'] ?? $post['slug']; ?>">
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
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

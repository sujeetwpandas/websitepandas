<?php get_header(); ?>
<style>
    /* 2. Header Section */
    header {
        display: flex;
        gap: 40px;
        align-items: center;
        margin-bottom: 50px;
        margin-top: 80px;
    }

    .header-image {
        flex: 1;
    }

    .header-image img {
        width: 100%;
        height: auto;
        border-radius: 20px;
        display: block;
        object-fit: cover;
    }

    .header-content {
        flex: 1.2;
    }

    .header-content h1 {
        font-size: 2.2rem;
        color: #111111;
        line-height: 1.25;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .meta-data {
        font-size: 0.9rem;
        color: #ff6b4a; /* Orange/Coral accent color from image */
        font-weight: 600;
    }

    .meta-data span {
        margin-right: 15px;
    }

    /* 3. Main Content Styling */
    main section {
        margin-bottom: 35px;
    }

    h2 {
        font-size: 40px !important;
        color: #111111;
        margin-bottom: 12px;
        font-weight: 700;
    }

    .case-content{
        margin-botttom: 30px !important
    }

    /* 4. Responsive Design for Mobile Devices */
    @media (max-width: 768px) {
        header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        
        .header-content h1 {
            font-size: 1.8rem;
        }

        body {
            padding: 20px 15px;
        }
    }

</style>
<div class="container">
    <header>
        <?php if(has_post_thumbnail()): ?>
            <div class="header-image">
                <img src="<?php echo get_the_post_thumbnail_url(); ?>" alt="<?php the_title(); ?>">
            </div>
        <?php endif; ?>
        <div class="header-content">
            <h1><?php the_title(); ?></h1>
            <div class="meta-data">
                <span>📅 <?php echo get_the_date('F d, Y'); ?></span>
                <span>👤 <?php echo get_the_author(); ?></span>
            </div>
        </div>
    </header>
    
    <div class="case-content">
        <?php the_content(); ?>
    </div>

    </main>
</div>
<?php get_footer(); ?>
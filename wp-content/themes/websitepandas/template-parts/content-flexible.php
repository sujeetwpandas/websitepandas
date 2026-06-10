<?php 
if(have_rows('content_sections')): 

    while(have_rows('content_sections')): the_row();

        if(get_row_layout() == 'hero_section'){

            get_template_part( 'template-parts/content', 'hero' );

        }elseif(get_row_layout() == 'brands_section'){

            get_template_part( 'template-parts/content', 'brands' );

        }elseif(get_row_layout() == 'contents_image_section'){

            get_template_part( 'template-parts/content', 'image' );

        }elseif(get_row_layout() == 'cta_section'){

            get_template_part( 'template-parts/content', 'cta' );

        }elseif(get_row_layout() == 'text_section'){

            get_template_part( 'template-parts/content', 'text' );

        }elseif(get_row_layout()=='counter_section'){

            get_template_part( 'template-parts/content', 'counter' );

        }elseif(get_row_layout() == 'overview_section'){

            get_template_part( 'template-parts/content', 'overview' );

        }elseif(get_row_layout() == 'tab_section'){

            get_template_part( 'template-parts/content', 'tab' );

        }elseif(get_row_layout() == 'testimonials_section'){

            get_template_part( 'template-parts/content', 'testimonials' );

        }elseif(get_row_layout() == 'info_section'){

            get_template_part( 'template-parts/content', 'info' );

        }elseif(get_row_layout() == 'process_section'){

            get_template_part( 'template-parts/content', 'process' );

        }elseif(get_row_layout() == 'stories_section'){

            get_template_part( 'template-parts/content', 'stories' );

        }elseif(get_row_layout() == 'blog_section'){

            get_template_part( 'template-parts/content', 'blog' );

        }elseif(get_row_layout() == 'form_section'){

            get_template_part( 'template-parts/content', 'form' );

        }elseif(get_row_layout() == 'banner_section'){

            get_template_part( 'template-parts/content', 'banner' );

        }elseif(get_row_layout() == 'intro_section'){

            get_template_part( 'template-parts/content', 'intro' );

        }

        elseif(get_row_layout() == 'about_section'){

            get_template_part( 'template-parts/content', 'about' );

        } elseif(get_row_layout() == 'functionality_section'){

            get_template_part( 'template-parts/content', 'functionality' );

        }elseif(get_row_layout() == 'commitment_section'){

            get_template_part( 'template-parts/content', 'commitment' );

        }elseif(get_row_layout() == 'technology_section'){

            get_template_part( 'template-parts/content', 'technology' );

        }elseif(get_row_layout() == 'timeline_section'){

            get_template_part( 'template-parts/content', 'timeline' );

        }elseif(get_row_layout() == 'faq_section'){

            get_template_part( 'template-parts/content', 'faq' );

        }elseif(get_row_layout() == 'flow_section'){

            get_template_part( 'template-parts/content', 'flow' );

        }elseif(get_row_layout() == 'content_section'){

            get_template_part( 'template-parts/content', 'content' );

        }elseif(get_row_layout() == 'graph_section'){

            get_template_part( 'template-parts/content', 'graph' );

        }elseif(get_row_layout() == 'benefit_section'){
           
            get_template_part( 'template-parts/content', 'benefit' );
       
        }elseif(get_row_layout() == 'usps_section'){
           
            get_template_part( 'template-parts/content', 'usps' );
        }
        

        elseif(get_row_layout() == 'comprehensive_section'){

            get_template_part( 'template-parts/content', 'comprehensive' );

        }elseif(get_row_layout() == 'genuine_section'){

            get_template_part( 'template-parts/content', 'genuine' );

        }elseif(get_row_layout() == 'review_section'){

            get_template_part( 'template-parts/content', 'review' );

        }elseif(get_row_layout() == 'trend_section'){

            get_template_part( 'template-parts/content', 'trend' );

        }elseif(get_row_layout() == 'list_section'){

            get_template_part( 'template-parts/content', 'list' );

        }elseif(get_row_layout() == 'columns_section'){

            get_template_part( 'template-parts/content', 'columns' );

        }elseif(get_row_layout() == 'process_section'){

            get_template_part( 'template-parts/content', 'process' );

        }elseif(get_row_layout() == 'development_section'){

            get_template_part( 'template-parts/content', 'development' );

        }elseif(get_row_layout() == 'two_columns_section'){

            get_template_part( 'template-parts/content', 'two' );

        }elseif(get_row_layout() == 'describe_section'){
            
            get_template_part( 'template-parts/content', 'describe' );

        }elseif(get_row_layout() == 'tech_section'){

            get_template_part( 'template-parts/content', 'tech' );

        }elseif(get_row_layout() == 'features_section'){

            get_template_part( 'template-parts/content', 'features' );

        }elseif(get_row_layout() == 'highlights_section'){

            get_template_part( 'template-parts/content', 'highlights' );

        }elseif(get_row_layout() == 'buttons_section'){

            get_template_part( 'template-parts/content', 'buttons' );

        }elseif(get_row_layout() == 'tech_list_section'){

            get_template_part( 'template-parts/content', 'techlist' );

        }elseif(get_row_layout() == 'case_study_section'){

            get_template_part( 'template-parts/content', 'casestudy' );
     
        }elseif(get_row_layout() == 'page_banner_section'){

             get_template_part( 'template-parts/content', 'page-banner' );
        }


    endwhile;

endif;
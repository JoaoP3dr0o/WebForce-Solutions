<?php get_header(); ?>
<img class="img-fluid" src="<?php header_image(); ?>" height="<?php echo get_custom_header()->height; ?>" width="<?php echo get_custom_header()->width; ?>" alt="" />
     <div class="content-area">
            <main>               
                <section class="middle-area">
                    <div class="container">
                        <div class="row">
                            <?php get_sidebar('blog');?>
                            <div class="news col-md-8">
                                <?php
                                //Se houver algum post
                                if(have_posts()):
                                    //Enquanto houver posts, mostre-os
                                    while(have_posts() ): the_post();
                                ?>  
                                <?php get_template_part('template-parts/content', get_post_format());?>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <p>Não há posts para serem mostrados nesse momento<p>

                                <?php endif; ?>   
                            </div>
                        </div>
                    </div>
                </section>                
            </main>
     </div>
<?php get_footer(); ?>  
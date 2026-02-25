<?php

/**
 * Template Name: Candidate
 */
require_page_access('candidate', 'candidate');

?>
<?php get_header(); ?>
<section class="section-wrapper p-0">
    <div class="my-account">
        <?php get_template_part(TEMPLATES_PARTS, 'account-sidebar'); ?>
        <main class="account-content">
            <div class="account-content-wrapper">
                <div class="tab-content js-tab-init">
                    <div class="account-tab-content">
                        <div class="account-tab-title">
                            <h3><?php _e('Dashboard', 'damigoo-team'); ?></h3>
                        </div>
                        <div class="account-tab-body">
                            <div class="dashboard">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        List Jobs
                                                    </div>
                                                    <div class="dashboard__count">
                                                        5
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        Applied Jobs
                                                    </div>
                                                    <div class="dashboard__count">
                                                        10
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        Profile Views
                                                    </div>
                                                    <div class="dashboard__count">
                                                        15
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        Massages
                                                    </div>
                                                    <div class="dashboard__count">
                                                        3
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>
<script>
    $(document).ready(function() {
        var $items = $(".account-menu .nav-link");
        if ($items.filter('.active').length === 0) {
            $items.first().addClass('active');
        }
    })
</script>
<?php get_footer(); ?>
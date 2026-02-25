<?php
/**
 * Template Name: Employer
 */
require_page_access('employer', ['employer', 'administrator']);
$user_id = get_current_user_id() ?? 0;
$total_jobs = get_total_job($user_id);
$total_jobs_activated = get_total_job($user_id);
$total_applicants = get_total_apply_jobs($user_id);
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
                                                        Total Jobs
                                                    </div>
                                                    <div class="dashboard__count">
                                                        <?php echo esc_html($total_jobs); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        Active Jobs
                                                    </div>
                                                    <div class="dashboard__count">
                                                        <?php echo esc_html($total_jobs_activated); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        Total Applicants
                                                    </div>
                                                    <div class="dashboard__count">
                                                        <?php echo esc_html($total_applicants); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 col-sm-12">
                                            <div class="dashboard__inner">
                                                <div class="dashboard__item">
                                                    <div class="dashboard__title">
                                                        New Jobs
                                                    </div>
                                                    <div class="dashboard__count">
                                                        <?php echo esc_html($total_applicants); ?>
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
<?php
defined('MOODLE_INTERNAL') || die();
echo $OUTPUT->doctype();
?>
<html lang="en">
<head>
    <title><?php echo $OUTPUT->page_title(); ?></title>
    <?php echo $OUTPUT->standard_head_html(); ?>
    <link rel="stylesheet" href="<?php echo $CFG->wwwroot; ?>/theme/adminlte/style/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <!-- Add AdminLTE navbar content -->
        <?php echo $OUTPUT->navbar(); ?>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <!-- Add AdminLTE sidebar content -->
        <div class="sidebar">
            <?php echo $OUTPUT->blocks('side-pre'); ?>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid">
                <?php echo $OUTPUT->main_content(); ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <footer class="main-footer">
        <strong>&copy; <?php echo date('Y'); ?> Your Moodle Site</strong>
    </footer>

</div>

<?php echo $OUTPUT->standard_end_of_body_html(); ?>
<script src="<?php echo $CFG->wwwroot; ?>/theme/adminlte/javascript/adminlte.min.js"></script>
</body>
</html>

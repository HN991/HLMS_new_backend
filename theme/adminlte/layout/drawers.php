<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * A drawer based layout for the boost theme.
 *
 * @package   theme_boost
 * @copyright 2021 Bas Brands
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/behat/lib.php');
require_once($CFG->dirroot . '/course/lib.php');

// Add block button in editing mode.
$addblockbutton = $OUTPUT->addblockbutton();

// user_preference_allow_ajax_update('drawer-open-index', PARAM_BOOL);
// user_preference_allow_ajax_update('drawer-open-block', PARAM_BOOL);

if (isloggedin()) {
    $courseindexopen = (get_user_preferences('drawer-open-index', true) == true);
    $blockdraweropen = (get_user_preferences('drawer-open-block') == true);
} else {
    $courseindexopen = false;
    $blockdraweropen = false;
}

if (defined('BEHAT_SITE_RUNNING')) {
    $blockdraweropen = true;
}

$extraclasses = ['uses-drawers'];
if ($courseindexopen) {
    $extraclasses[] = 'drawer-open-index';
}

$blockshtml = $OUTPUT->blocks('side-pre');
$hasblocks = (strpos($blockshtml, 'data-block=') !== false || !empty($addblockbutton));
if (!$hasblocks) {
    $blockdraweropen = false;
}
$courseindex = core_course_drawer();
if (!$courseindex) {
    $courseindexopen = false;
}

$bodyattributes = $OUTPUT->body_attributes($extraclasses);
$forceblockdraweropen = $OUTPUT->firstview_fakeblocks();

$secondarynavigation = false;
$overflow = '';
if ($PAGE->has_secondary_navigation()) {
    $tablistnav = $PAGE->has_tablist_secondary_navigation();
    $moremenu = new \core\navigation\output\more_menu($PAGE->secondarynav, 'nav-tabs', true, $tablistnav);
    $secondarynavigation = $moremenu->export_for_template($OUTPUT);
    $overflowdata = $PAGE->secondarynav->get_overflow_menu_data();
    if (!is_null($overflowdata)) {
        $overflow = $overflowdata->export_for_template($OUTPUT);
    }
}
$systemcontext = context_system::instance();
$primary = new core\navigation\output\primary($PAGE);
$renderer = $PAGE->get_renderer('core');
$primarymenu = $primary->export_for_template($renderer);
$buildregionmainsettings = !$PAGE->include_region_main_settings_in_header_actions() && !$PAGE->has_secondary_navigation();
// If the settings menu will be included in the header then don't add it here.
$regionmainsettingsmenu = $buildregionmainsettings ? $OUTPUT->region_main_settings_menu() : false;
//require_once($CFG->dirroot . '/blocks/iomad_company_admin/index.php');
$header = $PAGE->activityheader;
$headercontent = $header->export_for_template($renderer);
$panes = [];
$url = '/my';
$selected = true;
if (iomad::has_capability('block/iomad_company_admin:companymanagement_view', $systemcontext)) {
    $tabs[] = [
        'category' => 'CompanyAdmin',
        'icon' => 'fa-building',
        'selected' => $selected,
        'label' => get_string('companymanagement', 'block_iomad_company_admin')
    ];
    $panes[1] = ['label' => get_string('companymanagement', 'block_iomad_company_admin'),'category' => 'CompanyAdmin', 'items' => [], 'selected' => $selected];
    $selected = false;
}
if (iomad::has_capability('block/iomad_company_admin:usermanagement_view', $systemcontext)) {
    $tabs[] = [
        'category' => 'UserAdmin',
        'icon' => 'fa-user',
        'selected' => $selected,
        'label' => get_string('usermanagement', 'block_iomad_company_admin')
    ];
    $panes[2] = ['label' => get_string('usermanagement', 'block_iomad_company_admin'),'category' => 'UserAdmin', 'items' => [], 'selected' => $selected];
    $selected = false;
}
if (iomad::has_capability('block/iomad_company_admin:coursemanagement_view', $systemcontext)) {
    $tabs[] = [
        'category' => 'CourseAdmin',
        'icon' => 'fa-file-text',
        'selected' => $selected,
        'label' => get_string('coursemanagement', 'block_iomad_company_admin')
    ];
    $panes[3] = ['label' => get_string('coursemanagement', 'block_iomad_company_admin'),'category' => 'CourseAdmin', 'items' => [], 'selected' => $selected];
    $selected = false;
}


// if (iomad::has_capability('local/socialwall:manage', $systemcontext)) {
//     $tabs[] = [
//         'category' => 'tool',
//         'icon' => 'fa-legal',
//         'selected' => $selected,
//         'label' => 'Socialwall'
//     ];
//     $panes[4] = ['label' => 'Sccialwall','category' => 'tool', 'items' => [], 'selected' => $selected];
//     $selected = false;
// }


// if (iomad::has_capability('block/iomad_company_admin:competencymanagement_view', $systemcontext)) {
//     $tabs[] = [
//         'category' => 'CompetencyAdmin',
//         'icon' => 'fa-cubes',
//         'selected' => $selected,
//         'label' => get_string('competencymanagement', 'block_iomad_company_admin')
//     ];
//     $panes[5] = ['label' => get_string('competencymanagement', 'block_iomad_company_admin'),'category' => 'CompetencyAdmin', 'items' => [], 'selected' => $selected];
//     $selected = false;
// }
// if (iomad::has_capability('block/iomad_commerce:admin_view', $systemcontext)) {
//     $tabs[] = [
//         'category' => 'ECommrceAdmin',
//         'icon' => 'fa-truck',
//         'selected' => $selected,
//         'label' => get_string('blocktitle', 'block_iomad_commerce')
//     ];
//     $panes[6] = ['label' => get_string('blocktitle', 'block_iomad_commerce'),'category' => 'ECommerceAdmin', 'items' => [], 'selected' => $selected];
//     $selected = false;
// }
// if (iomad::has_capability('block/iomad_microlearning:view', $systemcontext)) {
//     $tabs[] = [
//         'category' => 'MicrolearningAdmin',
//         'icon' => 'fa-microchip',
//         'selected' => false,
//         'label' => get_string('threads', 'block_iomad_microlearning')
//     ];
//     $panes[7] = ['label' => get_string('threads', 'block_iomad_microlearning'),'category' => 'MicrolearningAdmin', 'items' => [], 'selected' => $selected];
//     $selected = false;
// }
if (iomad::has_capability('block/iomad_reports:view', $systemcontext)) {
    $tabs[] = [
        'category' => 'Reports',
        'icon' => 'fa-bar-chart-o',
        'selected' => $selected,
        'label' => get_string('reports', 'block_iomad_company_admin')
    ];
    $panes[8] = ['label' => get_string('reports', 'block_iomad_company_admin'),'category' => 'Reports', 'items' => [], 'selected' => $selected];
    $selected = false;
}
// Build content for selected tab (from menu array).
$menus = [];
$plugins = get_plugins_with_function('menu', $file = 'db/iomadmenu.php', $include = true);
unset($plugins['block']['iomad_company_admin']);
$plugins['block'] = array('iomad_company_admin' => 'block_iomad_company_admin_menu') + $plugins['block'];
foreach ($plugins as $plugintype) {
    foreach ($plugintype as $plugin => $menufunction) {
        $menus += $menufunction();
    }
}


$somethingtodisplay = false;
foreach ($menus as $key => $menu) {
    $tab = $menu['tab'];

    // If no 'pane' for tab then move on
    if (empty($panes[$tab])) {
        continue;
    }

    // If no capability then move on.
    if (!iomad::has_capability($menu['cap'], $systemcontext)) {
        continue;
    }
    $somethingtodisplay = true;

    // Build correct url.
    if (substr($menu['url'], 0, 1) == '/') {
        $url = new moodle_url($menu['url']);
    } else {
        $url = new moodle_url('/blocks/iomad_company_admin/' . $menu['url']);
    }

    // Get topic image icon
    if (((empty($USER->theme) && (strpos($CFG->theme, 'iomad') !== false)) || (strpos($USER->theme, 'iomad') !== false))  && !empty($menu['icon'])) {
        $icon = $menu['icon'];
    } else if (!empty($menu['icondefault'])) {
        $imgsrc = $OUTPUT->image_url($menu['icondefault'], 'block_iomad_company_admin');
        $icon = '"><img src="'.$imgsrc.'" alt="'.$menu['name'].'" /></br';
    } else {
        $icon = '';
    }

    // Get topic action icon
    if (!empty($menu['iconsmall'])) {
        $iconsmall = $menu['iconsmall'];
    } else {
        $iconsmall = '';
    }

    // Get Action description
    if (!empty($menu['name'])) {
        $action = $menu['name'];
    } else {
        $action = '';
    }

    // Construct tabbed entry
    $menu['action'] = $action;
    $menu['iconsmall'] = $iconsmall;
    $menu['icon'] = $icon;
    $menu['url'] = $url;
    $panes[$tab]['items'][] = $menu;
}



$templatecontext = [
    'sitename' => format_string($SITE->shortname, true, ['context' => context_course::instance(SITEID), "escape" => false]),
    'output' => $OUTPUT,
    'sidepreblocks' => $blockshtml,
    'hasblocks' => $hasblocks,
    'bodyattributes' => $bodyattributes,
    'courseindexopen' => $courseindexopen,
    'blockdraweropen' => $blockdraweropen,
    'courseindex' => $courseindex,
    'primarymoremenu' => $primarymenu['moremenu'],
    'secondarymoremenu' => $secondarynavigation ?: false,
    'mobileprimarynav' => $primarymenu['mobileprimarynav'],
    'usermenu' => $primarymenu['user'],
    'langmenu' => $primarymenu['lang'],
    'forceblockdraweropen' => $forceblockdraweropen,
    'regionmainsettingsmenu' => $regionmainsettingsmenu,
    'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
    'overflow' => $overflow,
    'headercontent' => $headercontent,
    'addblockbutton' => $addblockbutton,
    'panes' => array_values($panes),
    'siteadmin' => is_siteadmin(),
    'dashboardLink' =>  new moodle_url('/my'),
    'siteadminLink' => new moodle_url('/admin/search.php'),
    'socialwall' => new moodle_url('/local/socialwall/manage.php'),
    
    
];
echo $OUTPUT->render_from_template('theme_adminlte/drawers', $templatecontext);

<?php
namespace local_company_admin\forms;

use moodleform;
use HTML_QuickForm_text;

require_once($CFG->libdir . '/formslib.php');

class user_search_form extends moodleform {
    public function definition() {
        $mform = $this->_form;

        // Bootstrap horizontal layout
        $mform->addElement('html', '<div class="container-fluid"><div class="row g-2 align-items-end">');

        // First name
        $customhtml = '
        <div class="col-md-3 mb-3">
            <label for="id_firstname" class="form-label">' . get_string('firstname') . '</label>
            <input type="text" name="firstname" id="id_firstname" class="form-control">
        </div>';
        $mform->addElement('html', $customhtml);

        // Last name
       $customhtml = '
        <div class="col-md-3 mb-3">
            <label for="id_lastname" class="form-label">' . get_string('lastname') . '</label>
            <input type="text" name="lastname" id="id_lastname" class="form-control" >
        </div>';
        $mform->addElement('html', $customhtml);

        // Email
        $customhtml = '
        <div class="col-md-3 mb-3">
            <label for="id_email" class="form-label">' . get_string('email') . '</label>
            <input type="email" name="email" id="id_email" class="form-control">
        </div>';
        $mform->addElement('html', $customhtml);


        // Search button
        $customhtml = '
        <div class="col-md-3 mb-3">
            <button type="submit" name="submitbutton" class="btn btn-primary w-100">
                ' . get_string('search') . '
            </button>
        </div>';
        $mform->addElement('html', $customhtml);


        // Close row + container
        $mform->addElement('html', '</div></div>');
    }
}
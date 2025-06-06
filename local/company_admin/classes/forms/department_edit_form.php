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
 * @package   block_iomad_company_admin
 * @copyright 2021 Derick Turner
 * @author    Derick Turner
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_company_admin\forms;

use \company_moodleform;
use \company;

class department_edit_form extends company_moodleform {
    protected $selectedcompany = 0;
    protected $company = null;
    protected $deptid = 0;
    protected $output = null;
    protected $departmentid;
    protected $parentid;

    public function __construct($actionurl, $companyid, $departmentid, $output) {
        global $CFG, $DB;

        $this->selectedcompany = $companyid;
        $this->departmentid = $departmentid;
        $this->output = $output;
        if (!empty($departmentid)) {
            $this->department = $DB->get_record('department', array('id' => $departmentid));
            $this->parentid = $this->department->parent;
        } else {
            $this->parentid = 0;
        }
        parent::__construct($actionurl);
    }

    public function definition() {
        global $CFG, $output;

        $mform =& $this->_form;
        $company = new company($this->selectedcompany);

        if (!empty($this->departmentid)) {
            $ignorecurrentbranch = $this->departmentid;
        } else {
            $ignorecurrentbranch = false;
        }

        // Determine dynamic header title.
        if (empty($this->department)) {
            $cardtitle = get_string('createdepartment', 'block_iomad_company_admin');
        } else {
            $cardtitle = get_string('editdepartments', 'block_iomad_company_admin');
        }

        // Inject dynamic title into AdminLTE card.
        $mform->addElement('html', '
            <div class="col-md-12">
                <div class="card card-primary card-outline mb-4">
                    <div class="card-header">
                        <div class="card-title">' . $cardtitle . '</div>
                    </div>
        ');
                  
        $mform->addElement('html','<div class="card-body">');
        
        // if (empty($this->department)) {
        //     $mform->addElement('header', 'header',
        //                         get_string('createdepartment', 'block_iomad_company_admin'));
        // } else {
        //     $mform->addElement('header', 'header',
        //                         get_string('editdepartments', 'block_iomad_company_admin'));
        // }

        $mform->addElement('hidden', 'departmentid', $this->departmentid);
        $mform->setType('departmentid', PARAM_INT);

        // Display department select html (create only)
        // $mform->addElement('html', '<p>' . get_string('parentdepartment', 'block_iomad_company_admin') . '</p>');
        
        $output->display_tree_selector_form($company, $mform, $this->parentid);

        $fullnamedepartment = '
        <div class="row mb-3">
            <label for="id_fullname" class="col-sm-2 col-form-label">
                ' . get_string('fullnamedepartment', 'block_iomad_company_admin') . '
                <span data-bs-toggle="tooltip" title="' . get_string('helptext_fullnamedepartment', 'block_iomad_company_admin') . '">
                    <i class="fas fa-question-circle text-muted ms-1"></i>
                </span>
            </label>
            <div class="col-sm-10">
                <input type="text" name="fullname" id="id_fullname" class="form-control w-100" maxlength="254" required
                    oninvalid="this.setCustomValidity(\'' . get_string('missingfullnamedepartment', 'block_iomad_company_admin') . '\')"
                    oninput="this.setCustomValidity(\'\')">
            </div>
        </div>';
        $mform->addElement('html', $fullnamedepartment);


        $id_shortname = '
        <div class="row mb-3">
            <label for="id_shortname" class="col-sm-2 col-form-label">
                ' . get_string('shortnamedepartment', 'block_iomad_company_admin') . '
                <span data-bs-toggle="tooltip" title="' . get_string('helptext_shortnamedepartment', 'block_iomad_company_admin') . '">
                    <i class="fas fa-question-circle text-muted ms-1"></i>
                </span>
            </label>
            <div class="col-sm-10">
                <input type="text" name="shortname" id="id_shortname" class="form-control w-100" maxlength="100" required
                    oninvalid="this.setCustomValidity(\'' . get_string('missingshortnamedepartment', 'block_iomad_company_admin') . '\')"
                    oninput="this.setCustomValidity(\'\')">
            </div>
        </div>';
        $mform->addElement('html', $id_shortname);

        $this->add_action_buttons();
        $mform->addElement('html','</div>');
        $mform->addElement('html','</div>');
    }

    public function validation($data, $files) {
        global $DB;

        $errors = array();

        if ($departmentbyname = $DB->get_record('department', array('company' => $this->selectedcompany, 'shortname' => trim($data['shortname'])))) {
            if ($departmentbyname->id != $this->departmentid) {
                $errors['shortname'] = get_string('departmentnameinuse', 'block_iomad_company_admin');
            }
        }

        if (!preg_match('/^[A-Za-z0-9_]+$/', trim($data['shortname']))) {
            // Check allowed pattern (numbers, letters and underscore).
            $errors['shortname'] = get_string('invalidshortnameerror', 'core_customfield');
        }

        return $errors;
    }
}
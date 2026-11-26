<?php

namespace LaveroAdmin\Admin\Forms\Controllers;

use LaveroAdmin\Admin\Controllers\AdminController;
use LaveroAdmin\Admin\Form;
use LaveroAdmin\Admin\Forms\Models\WebFormSubmission;
use LaveroAdmin\Admin\Grid;
use LaveroAdmin\Admin\Show;

class SubmissionController extends AdminController
{
    protected function title()
    {
        return trans('lavero-admin-forms::forms.submissions');
    }

    protected function grid(): Grid
    {
        $grid = new Grid(new WebFormSubmission());
        $grid->model()->orderBy('id', 'desc');
        $grid->disableCreateButton();

        $grid->column('id', __('admin.id'))->sortable();
        $grid->column('form.name', trans('lavero-admin-forms::forms.form'));
        $grid->column('status', 'Status')->label(['new' => 'danger', 'in_progress' => 'warning', 'done' => 'success']);
        $grid->column('ip', 'IP');
        $grid->column('created_at')->sortable();

        return $grid;
    }

    protected function detail($id): Show
    {
        $show = new Show(WebFormSubmission::findOrFail($id));
        $show->field('id');
        $show->field('form.name', trans('lavero-admin-forms::forms.form'));
        $show->field('status');
        $show->field('ip');
        $show->field('note');
        $show->field('payload')->unescape()->as(fn($p) => '<pre class="bg-light p-3 border rounded">' . htmlspecialchars(json_encode($p, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) . '</pre>');
        $show->field('created_at');
        return $show;
    }

    protected function form(): Form
    {
        $form = new Form(new WebFormSubmission());
        $form->select('status', 'Status')->options(['new' => 'New', 'in_progress' => 'In Progress', 'done' => 'Done']);
        $form->textarea('note', 'Note');
        return $form;
    }
}

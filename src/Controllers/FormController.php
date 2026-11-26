<?php

namespace LaveroAdmin\Admin\Forms\Controllers;

use LaveroAdmin\Admin\Controllers\AdminController;
use LaveroAdmin\Admin\Form;
use LaveroAdmin\Admin\Forms\Models\WebForm;
use LaveroAdmin\Admin\Grid;
use LaveroAdmin\Admin\Show;

class FormController extends AdminController
{
    protected function title()
    {
        return trans('lavero-admin-forms::forms.forms');
    }

    protected function grid(): Grid
    {
        $grid = new Grid(new WebForm());
        $grid->column('id', __('admin.id'))->sortable();
        $grid->column('name', trans('lavero-admin-forms::forms.name'));
        $grid->column('slug', 'Slug')->label('primary');
        $grid->column('is_active', trans('lavero-admin-forms::forms.is_active'))->switch();
        return $grid;
    }

    protected function detail($id): Show
    {
        $show = new Show(WebForm::findOrFail($id));
        $show->field('id');
        $show->field('name');
        $show->field('slug');
        $show->field('success_message');
        $show->field('is_active');
        return $show;
    }

    protected function form(): Form
    {
        $form = new Form(new WebForm());
        $form->text('name', trans('lavero-admin-forms::forms.name'))->rules('required');
        $form->text('slug', 'Slug')->rules('required')->placeholder('contact');
        $form->text('success_message', trans('lavero-admin-forms::forms.success_message'))->default('Thank you! Your message has been sent.');
        $form->table('fields', trans('lavero-admin-forms::forms.fields'), function ($table) {
            $table->text('name', 'Key')->rules('required');
            $table->text('label', 'Label');
            $table->select('type', 'Type')->options(['text' => 'Text', 'email' => 'Email', 'textarea' => 'Textarea', 'tel' => 'Phone'])->default('text');
            $table->switch('required', 'Required');
        });
        $form->switch('is_active', trans('lavero-admin-forms::forms.is_active'))->default(1);
        return $form;
    }
}

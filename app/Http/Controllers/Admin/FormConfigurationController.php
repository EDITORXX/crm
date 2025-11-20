<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormConfigurationController extends Controller
{
    /**
     * Display form configuration management page.
     */
    public function index()
    {
        $customerForm = FormConfiguration::where('form_type', 'customer_registration')
            ->orderBy('display_order')
            ->get()
            ->groupBy('section');
            
        $brokerForm = FormConfiguration::where('form_type', 'broker_registration')
            ->orderBy('display_order')
            ->get()
            ->groupBy('section');

        return view('admin.form-configuration.index', [
            'customerForm' => $customerForm,
            'brokerForm' => $brokerForm,
        ]);
    }

    /**
     * Store a new form field.
     */
    public function store(Request $request)
    {
        $request->validate([
            'form_type' => 'required|in:customer_registration,broker_registration',
            'field_key' => 'required|string|max:255',
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|string|max:50',
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'display_order' => 'integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'options' => 'nullable|array',
            'section' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'min_value' => 'nullable|numeric',
            'max_value' => 'nullable|numeric',
            'step_value' => 'nullable|numeric',
            'accept_file_types' => 'nullable|string',
            'max_file_size' => 'nullable|integer',
            'allow_multiple' => 'boolean',
            'component_config' => 'nullable|array',
            'icon' => 'nullable|string|max:100',
            'conditional_logic' => 'nullable|array',
        ]);

        // Check if field already exists
        $existing = FormConfiguration::where('form_type', $request->form_type)
            ->where('field_key', $request->field_key)
            ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'Field with this key already exists.']);
        }

        // Get max display order
        $maxOrder = FormConfiguration::where('form_type', $request->form_type)
            ->max('display_order') ?? 0;

        // Parse conditional_logic if provided as JSON string
        $conditionalLogic = $request->conditional_logic;
        if (is_string($conditionalLogic)) {
            $conditionalLogic = json_decode($conditionalLogic, true);
        }

        // Parse component_config if provided as JSON string
        $componentConfig = $request->component_config;
        if (is_string($componentConfig)) {
            $componentConfig = json_decode($componentConfig, true);
        }

        FormConfiguration::create([
            'form_type' => $request->form_type,
            'field_key' => $request->field_key,
            'field_label' => $request->field_label,
            'field_type' => $request->field_type,
            'is_required' => $request->boolean('is_required'),
            'is_visible' => $request->boolean('is_visible', true),
            'display_order' => $request->display_order ?? ($maxOrder + 1),
            'placeholder' => $request->placeholder,
            'help_text' => $request->help_text,
            'options' => $request->options,
            'section' => $request->section ?? 'general',
            'default_value' => $request->default_value,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
            'step_value' => $request->step_value ?? 1,
            'accept_file_types' => $request->accept_file_types,
            'max_file_size' => $request->max_file_size,
            'allow_multiple' => $request->boolean('allow_multiple'),
            'component_config' => $componentConfig,
            'icon' => $request->icon,
            'conditional_logic' => $conditionalLogic,
        ]);

        return back()->with('success', 'Field added successfully!');
    }

    /**
     * Show a form field for editing.
     */
    public function show($id)
    {
        $field = FormConfiguration::findOrFail($id);
        return response()->json($field);
    }

    /**
     * Update a form field.
     */
    public function update(Request $request, $id)
    {
        $field = FormConfiguration::findOrFail($id);

        $request->validate([
            'field_label' => 'required|string|max:255',
            'field_type' => 'required|string|max:50',
            'is_required' => 'boolean',
            'is_visible' => 'boolean',
            'display_order' => 'integer',
            'placeholder' => 'nullable|string',
            'help_text' => 'nullable|string',
            'options' => 'nullable|array',
            'section' => 'nullable|string|max:255',
            'default_value' => 'nullable|string',
            'min_value' => 'nullable|numeric',
            'max_value' => 'nullable|numeric',
            'step_value' => 'nullable|numeric',
            'accept_file_types' => 'nullable|string',
            'max_file_size' => 'nullable|integer',
            'allow_multiple' => 'boolean',
            'component_config' => 'nullable|array',
            'icon' => 'nullable|string|max:100',
            'conditional_logic' => 'nullable|array',
        ]);

        // Parse conditional_logic if provided as JSON string
        $conditionalLogic = $request->conditional_logic;
        if (is_string($conditionalLogic)) {
            $conditionalLogic = json_decode($conditionalLogic, true);
        }

        // Parse component_config if provided as JSON string
        $componentConfig = $request->component_config;
        if (is_string($componentConfig)) {
            $componentConfig = json_decode($componentConfig, true);
        }

        $field->update([
            'field_label' => $request->field_label,
            'field_type' => $request->field_type,
            'is_required' => $request->boolean('is_required'),
            'is_visible' => $request->boolean('is_visible'),
            'display_order' => $request->display_order ?? $field->display_order,
            'placeholder' => $request->placeholder,
            'help_text' => $request->help_text,
            'options' => $request->options,
            'section' => $request->section ?? 'general',
            'default_value' => $request->default_value,
            'min_value' => $request->min_value,
            'max_value' => $request->max_value,
            'step_value' => $request->step_value ?? $field->step_value ?? 1,
            'accept_file_types' => $request->accept_file_types,
            'max_file_size' => $request->max_file_size,
            'allow_multiple' => $request->boolean('allow_multiple'),
            'component_config' => $componentConfig,
            'icon' => $request->icon,
            'conditional_logic' => $conditionalLogic,
        ]);

        return back()->with('success', 'Field updated successfully!');
    }

    /**
     * Delete a form field.
     */
    public function destroy($id)
    {
        $field = FormConfiguration::findOrFail($id);
        $field->delete();

        return back()->with('success', 'Field deleted successfully!');
    }

    /**
     * Toggle field visibility.
     */
    public function toggleVisibility($id)
    {
        $field = FormConfiguration::findOrFail($id);
        $field->update(['is_visible' => !$field->is_visible]);

        return back()->with('success', 'Field visibility updated!');
    }

    /**
     * Reorder fields.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'fields' => 'required|array',
            'fields.*.id' => 'required|exists:form_configurations,id',
            'fields.*.order' => 'required|integer',
        ]);

        foreach ($request->fields as $item) {
            FormConfiguration::where('id', $item['id'])
                ->update(['display_order' => $item['order']]);
        }

        return response()->json(['success' => true]);
    }
}

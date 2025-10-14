// app/Http/Requests/StoreActivityRequest.php
// Request validation for better code organization

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'activity_type_id' => 'required|exists:activity_types,id',
            'activity_date' => 'required|date',
            'remarks' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'activity_type_id.required' => 'Please select an activity type.',
            'activity_type_id.exists' => 'The selected activity type is invalid.',
            'activity_date.required' => 'Please provide an activity date.',
            'activity_date.date' => 'Please provide a valid date.',
            'remarks.max' => 'Remarks cannot exceed 1000 characters.',
        ];
    }
}
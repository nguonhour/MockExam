<?php

// namespace App\Http\Requests;

// use Illuminate\Foundation\Http\FormRequest;

// class AdminAnswerKeysHistoryRequest extends FormRequest
// {
//     public function authorize()
//     {
//         return auth()->check() && auth()->user()->role === 'admin';
//     }

//     public function rules()
//     {
//         return [
//             'exam_id' => 'sometimes|exists:exams,id',
//             'action' => 'sometimes|in:created,updated,deleted,restored',
//             'admin_id' => 'sometimes|exists:users,id',
//             'requires_regrading' => 'sometimes|boolean',
//             'date_from' => 'sometimes|date',
//             'date_to' => 'sometimes|date|after_or_equal:date_from',
//             'per_page' => 'sometimes|integer|min:10|max:100'
//         ];
//     }
// }
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class AdminAnswerKeysHistoryRequest extends FormRequest{
    public function authorize()
    {
        return Auth::check() && Auth::user()->role === 'admin';
    }
    

    public function rules()
    {
        return [
            'exam_id' => 'sometimes|exists:exams,id',
            'action' => 'sometimes|in:created,updated,deleted,restored',
            'admin_id' => 'sometimes|exists:users,id',
            'requires_regrading' => 'sometimes|boolean',
            'date_from' => 'sometimes|date',
            'date_to' => 'sometimes|date|after_or_equal:date_from',
            'per_page' => 'sometimes|integer|min:10|max:100'
        ];
    }
}
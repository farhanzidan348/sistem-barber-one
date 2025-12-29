<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class LoyaltyProgramStoreRequest extends FormRequest {
  public function authorize(): bool { return true; }
  public function rules(): array {
    return [
      'nama_program'=>'required|string|max:100',
      'deskripsi'=>'nullable|string',
      'syarat_poin'=>'required|integer|min:1',
      'reward'=>'required|string|max:100'
    ];
  }
}

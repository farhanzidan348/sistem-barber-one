<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class AddWalkInPointRequest extends FormRequest {
  public function authorize(): bool { return true; }
  public function rules(): array {
    return [
      'id_pelanggan'=>'required|exists:pelanggan,id_pelanggan',
      'jumlah_poin'=>'required|integer|min:1',
      'keterangan'=>'nullable|string|max:255'
    ];
  }
}

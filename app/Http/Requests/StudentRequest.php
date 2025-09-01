<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "username"=>'required',
            "useremail"=>'required|email',
            "userpassword"=>'required|alpha_num|min:6',
            "usercity"=>'required',
            "userage"=>'required|numeric|min:18'
        ];
    }

    // public function messages(){
    //     return [
    //         "username.required" => ':attribute is required!',
    //         "useremail.required" => 'user email is required',
    //         "userpassword.required" => 'user password is required',
    //         "usercity.required" => 'user city is required',
    //         "userage.required" => 'user age is required',
    //         "userage.numeric" => 'user age must be numeric',
    //         "userage.min" => 'user age must be greater than 18',
    //         "useremail.email" => 'Enter the correct email address',
    //     ];
    // }

    public function attributes(){
        return [
            "username"=>'User Naam',
            "useremail"=>'User Emailll',
            "userpassword"=>'User Passssword',
            "usercity"=>'User Cityyyy',
            "userage"=>'User Aggge'
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            // 'username' => strtoupper($this->username),
            'username' => Str::slug($this->username),
        ]);
    }

    protected $stopOnFirstFailure = true;
}

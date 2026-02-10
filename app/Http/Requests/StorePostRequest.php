<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        $reglas =  [
            "name" => "required",
            "slug" => "required|unique:posts",
            "estatus" => "required|in:1,2",
            "file" => "image"
        ];

        if( ! empty($this->route()->parameter("post"))){
            $post = $this->route()->parameter("post");
            $reglas["slug"] = "required|unique:posts,slug," . $post->id;
        }

        if($this->estatus == 2){
            $reglas["category_id"] = "required";
            $reglas["tags"] = "required";
            $reglas["extract"] = "required";
            $reglas["body"] = "required";
        }

        return $reglas;

    }
}

<?php

namespace App\Models;

use App\Models\Product ;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{


    protected $fillable = [
        'name' , 'product_id'
    ];

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public static function saveImg($img , $product_id){

        $file = $_FILES['img']['name'];

        foreach($file as $key => $value){

            $imgName = $_FILES['img']['name'][$key];
            $tmp = $_FILES['img']['tmp_name'][$key];
            $extension = pathinfo($imgName , PATHINFO_EXTENSION ); 

            $newImgName = uniqid() . '.' . $extension ; 

            Image::create([
                'name'=>$newImgName ,
                'product_id'=>$product_id ,
            ]);
            
            move_uploaded_file($tmp , storage_path("app/public/images/$newImgName"));
        }


    }


    public static function deleteImg($product_id){

        $imgNames = Image::where('product_id',$product_id)->pluck('name'); // Array=>فيها اسامي الصور

        foreach($imgNames as $value){

            unlink(storage_path("app/public/images/$value"));
            Image::where('product_id',$product_id)->delete();
        }
    }

}

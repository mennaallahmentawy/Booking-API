<?php
namespace App\Service;

class ImageService{

    public function createFile($model, $file, $collection)
    {
        return $model->addMedia($file)->toMediaCollection($collection);
    }

    public function updateImage($model, $image, $collection)
    {
        if($model->getMedia($collection)->isNotEmpty())
        {
             $model->clearMediaCollection($collection);
        }
        return $this->createFile($model, $image, $collection);
    }

    public function deleteImage($model, $collection){
         if($model->getMedia($collection)->isNotEmpty())
        {
            return $model->clearMediaCollection($collection);
        }
    }
}

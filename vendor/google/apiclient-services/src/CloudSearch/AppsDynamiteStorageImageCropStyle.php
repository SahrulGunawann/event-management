<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteStorageImageCropStyle extends \Google\Model
{
  public $aspectRatio;
  
  public $type;

  public function setAspectRatio($aspectRatio)
  {
    $this->aspectRatio = $aspectRatio;
  }
  public function getAspectRatio()
  {
    return $this->aspectRatio;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AppsDynamiteStorageImageCropStyle::class, 'Google_Service_CloudSearch_AppsDynamiteStorageImageCropStyle');

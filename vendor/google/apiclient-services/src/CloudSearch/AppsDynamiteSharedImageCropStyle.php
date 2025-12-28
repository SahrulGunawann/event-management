<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedImageCropStyle extends \Google\Model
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


class_alias(AppsDynamiteSharedImageCropStyle::class, 'Google_Service_CloudSearch_AppsDynamiteSharedImageCropStyle');

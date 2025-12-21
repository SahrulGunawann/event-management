<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1ImageCropStyle extends \Google\Model
{
  
  public const TYPE_IMAGE_CROP_TYPE_UNSPECIFIED = 'IMAGE_CROP_TYPE_UNSPECIFIED';
  
  public const TYPE_SQUARE = 'SQUARE';
  
  public const TYPE_CIRCLE = 'CIRCLE';
  
  public const TYPE_RECTANGLE_CUSTOM = 'RECTANGLE_CUSTOM';
  
  public const TYPE_RECTANGLE_4_3 = 'RECTANGLE_4_3';
  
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


class_alias(GoogleAppsCardV1ImageCropStyle::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1ImageCropStyle');

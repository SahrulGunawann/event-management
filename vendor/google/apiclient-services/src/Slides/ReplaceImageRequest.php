<?php


namespace Google\Service\Slides;

class ReplaceImageRequest extends \Google\Model
{
  
  public const IMAGE_REPLACE_METHOD_IMAGE_REPLACE_METHOD_UNSPECIFIED = 'IMAGE_REPLACE_METHOD_UNSPECIFIED';
  
  public const IMAGE_REPLACE_METHOD_CENTER_INSIDE = 'CENTER_INSIDE';
  
  public const IMAGE_REPLACE_METHOD_CENTER_CROP = 'CENTER_CROP';
  
  public $imageObjectId;
  
  public $imageReplaceMethod;
  
  public $url;

  
  public function setImageObjectId($imageObjectId)
  {
    $this->imageObjectId = $imageObjectId;
  }
  
  public function getImageObjectId()
  {
    return $this->imageObjectId;
  }
  
  public function setImageReplaceMethod($imageReplaceMethod)
  {
    $this->imageReplaceMethod = $imageReplaceMethod;
  }
  
  public function getImageReplaceMethod()
  {
    return $this->imageReplaceMethod;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(ReplaceImageRequest::class, 'Google_Service_Slides_ReplaceImageRequest');

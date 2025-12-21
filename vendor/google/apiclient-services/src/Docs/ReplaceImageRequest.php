<?php


namespace Google\Service\Docs;

class ReplaceImageRequest extends \Google\Model
{
  
  public const IMAGE_REPLACE_METHOD_IMAGE_REPLACE_METHOD_UNSPECIFIED = 'IMAGE_REPLACE_METHOD_UNSPECIFIED';
  
  public const IMAGE_REPLACE_METHOD_CENTER_CROP = 'CENTER_CROP';
  
  public $imageObjectId;
  
  public $imageReplaceMethod;
  
  public $tabId;
  
  public $uri;

  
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
  
  public function setTabId($tabId)
  {
    $this->tabId = $tabId;
  }
  
  public function getTabId()
  {
    return $this->tabId;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ReplaceImageRequest::class, 'Google_Service_Docs_ReplaceImageRequest');

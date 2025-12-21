<?php


namespace Google\Service\Slides;

class ReplaceAllShapesWithImageRequest extends \Google\Collection
{
  
  public const IMAGE_REPLACE_METHOD_IMAGE_REPLACE_METHOD_UNSPECIFIED = 'IMAGE_REPLACE_METHOD_UNSPECIFIED';
  
  public const IMAGE_REPLACE_METHOD_CENTER_INSIDE = 'CENTER_INSIDE';
  
  public const IMAGE_REPLACE_METHOD_CENTER_CROP = 'CENTER_CROP';
  
  public const REPLACE_METHOD_CENTER_INSIDE = 'CENTER_INSIDE';
  
  public const REPLACE_METHOD_CENTER_CROP = 'CENTER_CROP';
  protected $collection_key = 'pageObjectIds';
  protected $containsTextType = SubstringMatchCriteria::class;
  protected $containsTextDataType = '';
  
  public $imageReplaceMethod;
  
  public $imageUrl;
  
  public $pageObjectIds;
  
  public $replaceMethod;

  
  public function setContainsText(SubstringMatchCriteria $containsText)
  {
    $this->containsText = $containsText;
  }
  
  public function getContainsText()
  {
    return $this->containsText;
  }
  
  public function setImageReplaceMethod($imageReplaceMethod)
  {
    $this->imageReplaceMethod = $imageReplaceMethod;
  }
  
  public function getImageReplaceMethod()
  {
    return $this->imageReplaceMethod;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setPageObjectIds($pageObjectIds)
  {
    $this->pageObjectIds = $pageObjectIds;
  }
  
  public function getPageObjectIds()
  {
    return $this->pageObjectIds;
  }
  
  public function setReplaceMethod($replaceMethod)
  {
    $this->replaceMethod = $replaceMethod;
  }
  
  public function getReplaceMethod()
  {
    return $this->replaceMethod;
  }
}


class_alias(ReplaceAllShapesWithImageRequest::class, 'Google_Service_Slides_ReplaceAllShapesWithImageRequest');

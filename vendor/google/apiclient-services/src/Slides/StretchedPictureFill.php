<?php


namespace Google\Service\Slides;

class StretchedPictureFill extends \Google\Model
{
  
  public $contentUrl;
  protected $sizeType = Size::class;
  protected $sizeDataType = '';

  
  public function setContentUrl($contentUrl)
  {
    $this->contentUrl = $contentUrl;
  }
  
  public function getContentUrl()
  {
    return $this->contentUrl;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(StretchedPictureFill::class, 'Google_Service_Slides_StretchedPictureFill');

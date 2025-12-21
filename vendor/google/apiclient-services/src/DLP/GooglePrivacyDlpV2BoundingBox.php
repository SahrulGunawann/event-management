<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2BoundingBox extends \Google\Model
{
  
  public $height;
  
  public $left;
  
  public $top;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setLeft($left)
  {
    $this->left = $left;
  }
  
  public function getLeft()
  {
    return $this->left;
  }
  
  public function setTop($top)
  {
    $this->top = $top;
  }
  
  public function getTop()
  {
    return $this->top;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(GooglePrivacyDlpV2BoundingBox::class, 'Google_Service_DLP_GooglePrivacyDlpV2BoundingBox');

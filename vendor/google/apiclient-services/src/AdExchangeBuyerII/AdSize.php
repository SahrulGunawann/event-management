<?php


namespace Google\Service\AdExchangeBuyerII;

class AdSize extends \Google\Model
{
  
  public const SIZE_TYPE_SIZE_TYPE_UNSPECIFIED = 'SIZE_TYPE_UNSPECIFIED';
  
  public const SIZE_TYPE_PIXEL = 'PIXEL';
  
  public const SIZE_TYPE_INTERSTITIAL = 'INTERSTITIAL';
  
  public const SIZE_TYPE_NATIVE = 'NATIVE';
  
  public const SIZE_TYPE_FLUID = 'FLUID';
  
  public $height;
  
  public $sizeType;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setSizeType($sizeType)
  {
    $this->sizeType = $sizeType;
  }
  
  public function getSizeType()
  {
    return $this->sizeType;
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


class_alias(AdSize::class, 'Google_Service_AdExchangeBuyerII_AdSize');

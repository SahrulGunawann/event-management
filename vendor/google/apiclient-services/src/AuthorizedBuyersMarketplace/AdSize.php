<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class AdSize extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PIXEL = 'PIXEL';
  
  public const TYPE_INTERSTITIAL = 'INTERSTITIAL';
  
  public const TYPE_NATIVE = 'NATIVE';
  
  public const TYPE_FLUID = 'FLUID';
  
  public $height;
  
  public $type;
  
  public $width;

  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(AdSize::class, 'Google_Service_AuthorizedBuyersMarketplace_AdSize');

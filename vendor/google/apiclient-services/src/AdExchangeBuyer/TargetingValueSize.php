<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueSize extends \Google\Model
{
  public $height;
  public $width;

  public function setHeight($height)
  {
    $this->height = $height;
  }
  public function getHeight()
  {
    return $this->height;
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


class_alias(TargetingValueSize::class, 'Google_Service_AdExchangeBuyer_TargetingValueSize');

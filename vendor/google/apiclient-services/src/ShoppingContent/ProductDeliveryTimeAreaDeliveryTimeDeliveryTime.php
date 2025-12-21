<?php


namespace Google\Service\ShoppingContent;

class ProductDeliveryTimeAreaDeliveryTimeDeliveryTime extends \Google\Model
{
  
  public $maxHandlingTimeDays;
  
  public $maxTransitTimeDays;
  
  public $minHandlingTimeDays;
  
  public $minTransitTimeDays;

  
  public function setMaxHandlingTimeDays($maxHandlingTimeDays)
  {
    $this->maxHandlingTimeDays = $maxHandlingTimeDays;
  }
  
  public function getMaxHandlingTimeDays()
  {
    return $this->maxHandlingTimeDays;
  }
  
  public function setMaxTransitTimeDays($maxTransitTimeDays)
  {
    $this->maxTransitTimeDays = $maxTransitTimeDays;
  }
  
  public function getMaxTransitTimeDays()
  {
    return $this->maxTransitTimeDays;
  }
  
  public function setMinHandlingTimeDays($minHandlingTimeDays)
  {
    $this->minHandlingTimeDays = $minHandlingTimeDays;
  }
  
  public function getMinHandlingTimeDays()
  {
    return $this->minHandlingTimeDays;
  }
  
  public function setMinTransitTimeDays($minTransitTimeDays)
  {
    $this->minTransitTimeDays = $minTransitTimeDays;
  }
  
  public function getMinTransitTimeDays()
  {
    return $this->minTransitTimeDays;
  }
}


class_alias(ProductDeliveryTimeAreaDeliveryTimeDeliveryTime::class, 'Google_Service_ShoppingContent_ProductDeliveryTimeAreaDeliveryTimeDeliveryTime');

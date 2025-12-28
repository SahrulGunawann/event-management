<?php


namespace Google\Service\ShoppingContent;

class TransitTableTransitTimeRowTransitTimeValue extends \Google\Model
{
  
  public $maxTransitTimeInDays;
  
  public $minTransitTimeInDays;

  
  public function setMaxTransitTimeInDays($maxTransitTimeInDays)
  {
    $this->maxTransitTimeInDays = $maxTransitTimeInDays;
  }
  
  public function getMaxTransitTimeInDays()
  {
    return $this->maxTransitTimeInDays;
  }
  
  public function setMinTransitTimeInDays($minTransitTimeInDays)
  {
    $this->minTransitTimeInDays = $minTransitTimeInDays;
  }
  
  public function getMinTransitTimeInDays()
  {
    return $this->minTransitTimeInDays;
  }
}


class_alias(TransitTableTransitTimeRowTransitTimeValue::class, 'Google_Service_ShoppingContent_TransitTableTransitTimeRowTransitTimeValue');

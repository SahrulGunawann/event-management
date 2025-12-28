<?php


namespace Google\Service\ShoppingContent;

class BusinessDayConfig extends \Google\Collection
{
  protected $collection_key = 'businessDays';
  
  public $businessDays;

  
  public function setBusinessDays($businessDays)
  {
    $this->businessDays = $businessDays;
  }
  
  public function getBusinessDays()
  {
    return $this->businessDays;
  }
}


class_alias(BusinessDayConfig::class, 'Google_Service_ShoppingContent_BusinessDayConfig');

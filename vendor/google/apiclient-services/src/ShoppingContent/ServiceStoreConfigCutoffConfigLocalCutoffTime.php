<?php


namespace Google\Service\ShoppingContent;

class ServiceStoreConfigCutoffConfigLocalCutoffTime extends \Google\Model
{
  
  public $hour;
  
  public $minute;

  
  public function setHour($hour)
  {
    $this->hour = $hour;
  }
  
  public function getHour()
  {
    return $this->hour;
  }
  
  public function setMinute($minute)
  {
    $this->minute = $minute;
  }
  
  public function getMinute()
  {
    return $this->minute;
  }
}


class_alias(ServiceStoreConfigCutoffConfigLocalCutoffTime::class, 'Google_Service_ShoppingContent_ServiceStoreConfigCutoffConfigLocalCutoffTime');

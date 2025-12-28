<?php


namespace Google\Service\MyBusinessPlaceActions;

class AvailableDay extends \Google\Model
{
  protected $fulfillmentDateType = Date::class;
  protected $fulfillmentDateDataType = '';
  
  public $lastOrderingTime;

  
  public function setFulfillmentDate(Date $fulfillmentDate)
  {
    $this->fulfillmentDate = $fulfillmentDate;
  }
  
  public function getFulfillmentDate()
  {
    return $this->fulfillmentDate;
  }
  
  public function setLastOrderingTime($lastOrderingTime)
  {
    $this->lastOrderingTime = $lastOrderingTime;
  }
  
  public function getLastOrderingTime()
  {
    return $this->lastOrderingTime;
  }
}


class_alias(AvailableDay::class, 'Google_Service_MyBusinessPlaceActions_AvailableDay');

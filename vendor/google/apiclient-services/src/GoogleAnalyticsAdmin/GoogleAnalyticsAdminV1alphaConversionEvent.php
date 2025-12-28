<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaConversionEvent extends \Google\Model
{
  
  public $createTime;
  
  public $custom;
  
  public $deletable;
  
  public $eventName;
  
  public $name;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustom($custom)
  {
    $this->custom = $custom;
  }
  
  public function getCustom()
  {
    return $this->custom;
  }
  
  public function setDeletable($deletable)
  {
    $this->deletable = $deletable;
  }
  
  public function getDeletable()
  {
    return $this->deletable;
  }
  
  public function setEventName($eventName)
  {
    $this->eventName = $eventName;
  }
  
  public function getEventName()
  {
    return $this->eventName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaConversionEvent::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaConversionEvent');

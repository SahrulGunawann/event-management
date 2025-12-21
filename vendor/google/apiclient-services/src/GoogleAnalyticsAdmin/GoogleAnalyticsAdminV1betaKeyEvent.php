<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaKeyEvent extends \Google\Model
{
  
  public const COUNTING_METHOD_COUNTING_METHOD_UNSPECIFIED = 'COUNTING_METHOD_UNSPECIFIED';
  
  public const COUNTING_METHOD_ONCE_PER_EVENT = 'ONCE_PER_EVENT';
  
  public const COUNTING_METHOD_ONCE_PER_SESSION = 'ONCE_PER_SESSION';
  
  public $countingMethod;
  
  public $createTime;
  
  public $custom;
  protected $defaultValueType = GoogleAnalyticsAdminV1betaKeyEventDefaultValue::class;
  protected $defaultValueDataType = '';
  
  public $deletable;
  
  public $eventName;
  
  public $name;

  
  public function setCountingMethod($countingMethod)
  {
    $this->countingMethod = $countingMethod;
  }
  
  public function getCountingMethod()
  {
    return $this->countingMethod;
  }
  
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
  
  public function setDefaultValue(GoogleAnalyticsAdminV1betaKeyEventDefaultValue $defaultValue)
  {
    $this->defaultValue = $defaultValue;
  }
  
  public function getDefaultValue()
  {
    return $this->defaultValue;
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


class_alias(GoogleAnalyticsAdminV1betaKeyEvent::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaKeyEvent');

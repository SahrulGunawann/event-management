<?php


namespace Google\Service\GoogleMarketingPlatformAdminAPI;

class PropertyUsage extends \Google\Model
{
  
  public const PROPERTY_TYPE_ANALYTICS_PROPERTY_TYPE_UNSPECIFIED = 'ANALYTICS_PROPERTY_TYPE_UNSPECIFIED';
  
  public const PROPERTY_TYPE_ANALYTICS_PROPERTY_TYPE_ORDINARY = 'ANALYTICS_PROPERTY_TYPE_ORDINARY';
  
  public const PROPERTY_TYPE_ANALYTICS_PROPERTY_TYPE_SUBPROPERTY = 'ANALYTICS_PROPERTY_TYPE_SUBPROPERTY';
  
  public const PROPERTY_TYPE_ANALYTICS_PROPERTY_TYPE_ROLLUP = 'ANALYTICS_PROPERTY_TYPE_ROLLUP';
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_UNSPECIFIED = 'ANALYTICS_SERVICE_LEVEL_UNSPECIFIED';
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_STANDARD = 'ANALYTICS_SERVICE_LEVEL_STANDARD';
  
  public const SERVICE_LEVEL_ANALYTICS_SERVICE_LEVEL_360 = 'ANALYTICS_SERVICE_LEVEL_360';
  
  public $accountId;
  
  public $billableEventCount;
  
  public $displayName;
  
  public $property;
  
  public $propertyType;
  
  public $serviceLevel;
  
  public $totalEventCount;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setBillableEventCount($billableEventCount)
  {
    $this->billableEventCount = $billableEventCount;
  }
  
  public function getBillableEventCount()
  {
    return $this->billableEventCount;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setPropertyType($propertyType)
  {
    $this->propertyType = $propertyType;
  }
  
  public function getPropertyType()
  {
    return $this->propertyType;
  }
  
  public function setServiceLevel($serviceLevel)
  {
    $this->serviceLevel = $serviceLevel;
  }
  
  public function getServiceLevel()
  {
    return $this->serviceLevel;
  }
  
  public function setTotalEventCount($totalEventCount)
  {
    $this->totalEventCount = $totalEventCount;
  }
  
  public function getTotalEventCount()
  {
    return $this->totalEventCount;
  }
}


class_alias(PropertyUsage::class, 'Google_Service_GoogleMarketingPlatformAdminAPI_PropertyUsage');

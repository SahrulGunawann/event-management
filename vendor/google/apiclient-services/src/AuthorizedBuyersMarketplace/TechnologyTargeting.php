<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class TechnologyTargeting extends \Google\Model
{
  protected $deviceCapabilityTargetingType = CriteriaTargeting::class;
  protected $deviceCapabilityTargetingDataType = '';
  protected $deviceCategoryTargetingType = CriteriaTargeting::class;
  protected $deviceCategoryTargetingDataType = '';
  protected $operatingSystemTargetingType = OperatingSystemTargeting::class;
  protected $operatingSystemTargetingDataType = '';

  
  public function setDeviceCapabilityTargeting(CriteriaTargeting $deviceCapabilityTargeting)
  {
    $this->deviceCapabilityTargeting = $deviceCapabilityTargeting;
  }
  
  public function getDeviceCapabilityTargeting()
  {
    return $this->deviceCapabilityTargeting;
  }
  
  public function setDeviceCategoryTargeting(CriteriaTargeting $deviceCategoryTargeting)
  {
    $this->deviceCategoryTargeting = $deviceCategoryTargeting;
  }
  
  public function getDeviceCategoryTargeting()
  {
    return $this->deviceCategoryTargeting;
  }
  
  public function setOperatingSystemTargeting(OperatingSystemTargeting $operatingSystemTargeting)
  {
    $this->operatingSystemTargeting = $operatingSystemTargeting;
  }
  
  public function getOperatingSystemTargeting()
  {
    return $this->operatingSystemTargeting;
  }
}


class_alias(TechnologyTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_TechnologyTargeting');

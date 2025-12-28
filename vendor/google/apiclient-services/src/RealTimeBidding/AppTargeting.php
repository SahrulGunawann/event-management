<?php


namespace Google\Service\RealTimeBidding;

class AppTargeting extends \Google\Model
{
  protected $mobileAppCategoryTargetingType = NumericTargetingDimension::class;
  protected $mobileAppCategoryTargetingDataType = '';
  protected $mobileAppTargetingType = StringTargetingDimension::class;
  protected $mobileAppTargetingDataType = '';

  
  public function setMobileAppCategoryTargeting(NumericTargetingDimension $mobileAppCategoryTargeting)
  {
    $this->mobileAppCategoryTargeting = $mobileAppCategoryTargeting;
  }
  
  public function getMobileAppCategoryTargeting()
  {
    return $this->mobileAppCategoryTargeting;
  }
  
  public function setMobileAppTargeting(StringTargetingDimension $mobileAppTargeting)
  {
    $this->mobileAppTargeting = $mobileAppTargeting;
  }
  
  public function getMobileAppTargeting()
  {
    return $this->mobileAppTargeting;
  }
}


class_alias(AppTargeting::class, 'Google_Service_RealTimeBidding_AppTargeting');

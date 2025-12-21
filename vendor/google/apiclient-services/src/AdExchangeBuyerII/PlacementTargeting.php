<?php


namespace Google\Service\AdExchangeBuyerII;

class PlacementTargeting extends \Google\Model
{
  protected $mobileApplicationTargetingType = MobileApplicationTargeting::class;
  protected $mobileApplicationTargetingDataType = '';
  protected $urlTargetingType = UrlTargeting::class;
  protected $urlTargetingDataType = '';

  
  public function setMobileApplicationTargeting(MobileApplicationTargeting $mobileApplicationTargeting)
  {
    $this->mobileApplicationTargeting = $mobileApplicationTargeting;
  }
  
  public function getMobileApplicationTargeting()
  {
    return $this->mobileApplicationTargeting;
  }
  
  public function setUrlTargeting(UrlTargeting $urlTargeting)
  {
    $this->urlTargeting = $urlTargeting;
  }
  
  public function getUrlTargeting()
  {
    return $this->urlTargeting;
  }
}


class_alias(PlacementTargeting::class, 'Google_Service_AdExchangeBuyerII_PlacementTargeting');

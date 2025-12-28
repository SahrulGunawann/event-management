<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class PlacementTargeting extends \Google\Model
{
  protected $mobileApplicationTargetingType = MobileApplicationTargeting::class;
  protected $mobileApplicationTargetingDataType = '';
  protected $uriTargetingType = UriTargeting::class;
  protected $uriTargetingDataType = '';

  
  public function setMobileApplicationTargeting(MobileApplicationTargeting $mobileApplicationTargeting)
  {
    $this->mobileApplicationTargeting = $mobileApplicationTargeting;
  }
  
  public function getMobileApplicationTargeting()
  {
    return $this->mobileApplicationTargeting;
  }
  
  public function setUriTargeting(UriTargeting $uriTargeting)
  {
    $this->uriTargeting = $uriTargeting;
  }
  
  public function getUriTargeting()
  {
    return $this->uriTargeting;
  }
}


class_alias(PlacementTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_PlacementTargeting');

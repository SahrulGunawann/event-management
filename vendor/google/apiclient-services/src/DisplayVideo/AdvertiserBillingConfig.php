<?php


namespace Google\Service\DisplayVideo;

class AdvertiserBillingConfig extends \Google\Model
{
  
  public $billingProfileId;

  
  public function setBillingProfileId($billingProfileId)
  {
    $this->billingProfileId = $billingProfileId;
  }
  
  public function getBillingProfileId()
  {
    return $this->billingProfileId;
  }
}


class_alias(AdvertiserBillingConfig::class, 'Google_Service_DisplayVideo_AdvertiserBillingConfig');

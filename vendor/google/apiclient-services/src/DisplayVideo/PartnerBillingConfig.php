<?php


namespace Google\Service\DisplayVideo;

class PartnerBillingConfig extends \Google\Model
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


class_alias(PartnerBillingConfig::class, 'Google_Service_DisplayVideo_PartnerBillingConfig');

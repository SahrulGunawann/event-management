<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1RepricingConfigEntitlementGranularity extends \Google\Model
{
  
  public $entitlement;

  
  public function setEntitlement($entitlement)
  {
    $this->entitlement = $entitlement;
  }
  
  public function getEntitlement()
  {
    return $this->entitlement;
  }
}


class_alias(GoogleCloudChannelV1RepricingConfigEntitlementGranularity::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1RepricingConfigEntitlementGranularity');

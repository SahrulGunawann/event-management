<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1AssociationInfo extends \Google\Model
{
  
  public $baseEntitlement;

  
  public function setBaseEntitlement($baseEntitlement)
  {
    $this->baseEntitlement = $baseEntitlement;
  }
  
  public function getBaseEntitlement()
  {
    return $this->baseEntitlement;
  }
}


class_alias(GoogleCloudChannelV1AssociationInfo::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1AssociationInfo');

<?php


namespace Google\Service\AndroidProvisioningPartner;

class UnclaimDevicesRequest extends \Google\Collection
{
  protected $collection_key = 'unclaims';
  protected $unclaimsType = PartnerUnclaim::class;
  protected $unclaimsDataType = 'array';

  
  public function setUnclaims($unclaims)
  {
    $this->unclaims = $unclaims;
  }
  
  public function getUnclaims()
  {
    return $this->unclaims;
  }
}


class_alias(UnclaimDevicesRequest::class, 'Google_Service_AndroidProvisioningPartner_UnclaimDevicesRequest');

<?php


namespace Google\Service\AndroidProvisioningPartner;

class ClaimDevicesRequest extends \Google\Collection
{
  protected $collection_key = 'claims';
  protected $claimsType = PartnerClaim::class;
  protected $claimsDataType = 'array';

  
  public function setClaims($claims)
  {
    $this->claims = $claims;
  }
  
  public function getClaims()
  {
    return $this->claims;
  }
}


class_alias(ClaimDevicesRequest::class, 'Google_Service_AndroidProvisioningPartner_ClaimDevicesRequest');

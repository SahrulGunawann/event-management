<?php


namespace Google\Service\CloudIdentity;

class OidcSsoInfo extends \Google\Model
{
  
  public $inboundOidcSsoProfile;

  
  public function setInboundOidcSsoProfile($inboundOidcSsoProfile)
  {
    $this->inboundOidcSsoProfile = $inboundOidcSsoProfile;
  }
  
  public function getInboundOidcSsoProfile()
  {
    return $this->inboundOidcSsoProfile;
  }
}


class_alias(OidcSsoInfo::class, 'Google_Service_CloudIdentity_OidcSsoInfo');

<?php


namespace Google\Service\CloudIdentity;

class SamlSsoInfo extends \Google\Model
{
  
  public $inboundSamlSsoProfile;

  
  public function setInboundSamlSsoProfile($inboundSamlSsoProfile)
  {
    $this->inboundSamlSsoProfile = $inboundSamlSsoProfile;
  }
  
  public function getInboundSamlSsoProfile()
  {
    return $this->inboundSamlSsoProfile;
  }
}


class_alias(SamlSsoInfo::class, 'Google_Service_CloudIdentity_SamlSsoInfo');

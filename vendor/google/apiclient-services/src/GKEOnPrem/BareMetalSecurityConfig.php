<?php


namespace Google\Service\GKEOnPrem;

class BareMetalSecurityConfig extends \Google\Model
{
  protected $authorizationType = Authorization::class;
  protected $authorizationDataType = '';

  
  public function setAuthorization(Authorization $authorization)
  {
    $this->authorization = $authorization;
  }
  
  public function getAuthorization()
  {
    return $this->authorization;
  }
}


class_alias(BareMetalSecurityConfig::class, 'Google_Service_GKEOnPrem_BareMetalSecurityConfig');

<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminSecurityConfig extends \Google\Model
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


class_alias(BareMetalAdminSecurityConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminSecurityConfig');

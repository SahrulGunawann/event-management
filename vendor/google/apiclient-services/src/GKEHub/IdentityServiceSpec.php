<?php


namespace Google\Service\GKEHub;

class IdentityServiceSpec extends \Google\Collection
{
  protected $collection_key = 'authMethods';
  protected $authMethodsType = IdentityServiceAuthMethod::class;
  protected $authMethodsDataType = 'array';
  protected $identityServiceOptionsType = IdentityServiceIdentityServiceOptions::class;
  protected $identityServiceOptionsDataType = '';

  
  public function setAuthMethods($authMethods)
  {
    $this->authMethods = $authMethods;
  }
  
  public function getAuthMethods()
  {
    return $this->authMethods;
  }
  
  public function setIdentityServiceOptions(IdentityServiceIdentityServiceOptions $identityServiceOptions)
  {
    $this->identityServiceOptions = $identityServiceOptions;
  }
  
  public function getIdentityServiceOptions()
  {
    return $this->identityServiceOptions;
  }
}


class_alias(IdentityServiceSpec::class, 'Google_Service_GKEHub_IdentityServiceSpec');

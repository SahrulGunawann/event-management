<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyCustomProviderAuthzExtension extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $resources;

  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(AuthzPolicyCustomProviderAuthzExtension::class, 'Google_Service_NetworkSecurity_AuthzPolicyCustomProviderAuthzExtension');

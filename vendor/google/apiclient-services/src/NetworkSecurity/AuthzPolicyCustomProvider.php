<?php


namespace Google\Service\NetworkSecurity;

class AuthzPolicyCustomProvider extends \Google\Model
{
  protected $authzExtensionType = AuthzPolicyCustomProviderAuthzExtension::class;
  protected $authzExtensionDataType = '';
  protected $cloudIapType = AuthzPolicyCustomProviderCloudIap::class;
  protected $cloudIapDataType = '';

  
  public function setAuthzExtension(AuthzPolicyCustomProviderAuthzExtension $authzExtension)
  {
    $this->authzExtension = $authzExtension;
  }
  
  public function getAuthzExtension()
  {
    return $this->authzExtension;
  }
  
  public function setCloudIap(AuthzPolicyCustomProviderCloudIap $cloudIap)
  {
    $this->cloudIap = $cloudIap;
  }
  
  public function getCloudIap()
  {
    return $this->cloudIap;
  }
}


class_alias(AuthzPolicyCustomProvider::class, 'Google_Service_NetworkSecurity_AuthzPolicyCustomProvider');

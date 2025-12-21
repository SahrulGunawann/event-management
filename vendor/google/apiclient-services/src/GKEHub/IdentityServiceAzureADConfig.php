<?php


namespace Google\Service\GKEHub;

class IdentityServiceAzureADConfig extends \Google\Model
{
  
  public $clientId;
  
  public $clientSecret;
  
  public $encryptedClientSecret;
  
  public $groupFormat;
  
  public $kubectlRedirectUri;
  
  public $tenant;
  
  public $userClaim;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret($clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  
  public function setEncryptedClientSecret($encryptedClientSecret)
  {
    $this->encryptedClientSecret = $encryptedClientSecret;
  }
  
  public function getEncryptedClientSecret()
  {
    return $this->encryptedClientSecret;
  }
  
  public function setGroupFormat($groupFormat)
  {
    $this->groupFormat = $groupFormat;
  }
  
  public function getGroupFormat()
  {
    return $this->groupFormat;
  }
  
  public function setKubectlRedirectUri($kubectlRedirectUri)
  {
    $this->kubectlRedirectUri = $kubectlRedirectUri;
  }
  
  public function getKubectlRedirectUri()
  {
    return $this->kubectlRedirectUri;
  }
  
  public function setTenant($tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
  
  public function setUserClaim($userClaim)
  {
    $this->userClaim = $userClaim;
  }
  
  public function getUserClaim()
  {
    return $this->userClaim;
  }
}


class_alias(IdentityServiceAzureADConfig::class, 'Google_Service_GKEHub_IdentityServiceAzureADConfig');

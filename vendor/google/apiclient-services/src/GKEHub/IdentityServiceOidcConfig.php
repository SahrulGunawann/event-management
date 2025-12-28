<?php


namespace Google\Service\GKEHub;

class IdentityServiceOidcConfig extends \Google\Model
{
  
  public $certificateAuthorityData;
  
  public $clientId;
  
  public $clientSecret;
  
  public $deployCloudConsoleProxy;
  
  public $enableAccessToken;
  
  public $encryptedClientSecret;
  
  public $extraParams;
  
  public $groupPrefix;
  
  public $groupsClaim;
  
  public $issuerUri;
  
  public $kubectlRedirectUri;
  
  public $scopes;
  
  public $userClaim;
  
  public $userPrefix;

  
  public function setCertificateAuthorityData($certificateAuthorityData)
  {
    $this->certificateAuthorityData = $certificateAuthorityData;
  }
  
  public function getCertificateAuthorityData()
  {
    return $this->certificateAuthorityData;
  }
  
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
  
  public function setDeployCloudConsoleProxy($deployCloudConsoleProxy)
  {
    $this->deployCloudConsoleProxy = $deployCloudConsoleProxy;
  }
  
  public function getDeployCloudConsoleProxy()
  {
    return $this->deployCloudConsoleProxy;
  }
  
  public function setEnableAccessToken($enableAccessToken)
  {
    $this->enableAccessToken = $enableAccessToken;
  }
  
  public function getEnableAccessToken()
  {
    return $this->enableAccessToken;
  }
  
  public function setEncryptedClientSecret($encryptedClientSecret)
  {
    $this->encryptedClientSecret = $encryptedClientSecret;
  }
  
  public function getEncryptedClientSecret()
  {
    return $this->encryptedClientSecret;
  }
  
  public function setExtraParams($extraParams)
  {
    $this->extraParams = $extraParams;
  }
  
  public function getExtraParams()
  {
    return $this->extraParams;
  }
  
  public function setGroupPrefix($groupPrefix)
  {
    $this->groupPrefix = $groupPrefix;
  }
  
  public function getGroupPrefix()
  {
    return $this->groupPrefix;
  }
  
  public function setGroupsClaim($groupsClaim)
  {
    $this->groupsClaim = $groupsClaim;
  }
  
  public function getGroupsClaim()
  {
    return $this->groupsClaim;
  }
  
  public function setIssuerUri($issuerUri)
  {
    $this->issuerUri = $issuerUri;
  }
  
  public function getIssuerUri()
  {
    return $this->issuerUri;
  }
  
  public function setKubectlRedirectUri($kubectlRedirectUri)
  {
    $this->kubectlRedirectUri = $kubectlRedirectUri;
  }
  
  public function getKubectlRedirectUri()
  {
    return $this->kubectlRedirectUri;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
  
  public function setUserClaim($userClaim)
  {
    $this->userClaim = $userClaim;
  }
  
  public function getUserClaim()
  {
    return $this->userClaim;
  }
  
  public function setUserPrefix($userPrefix)
  {
    $this->userPrefix = $userPrefix;
  }
  
  public function getUserPrefix()
  {
    return $this->userPrefix;
  }
}


class_alias(IdentityServiceOidcConfig::class, 'Google_Service_GKEHub_IdentityServiceOidcConfig');

<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlow extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $authCode;
  
  public $authUri;
  
  public $clientId;
  protected $clientSecretType = GoogleCloudConnectorsV1Secret::class;
  protected $clientSecretDataType = '';
  
  public $enablePkce;
  
  public $pkceVerifier;
  
  public $redirectUri;
  
  public $scopes;

  
  public function setAuthCode($authCode)
  {
    $this->authCode = $authCode;
  }
  
  public function getAuthCode()
  {
    return $this->authCode;
  }
  
  public function setAuthUri($authUri)
  {
    $this->authUri = $authUri;
  }
  
  public function getAuthUri()
  {
    return $this->authUri;
  }
  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setClientSecret(GoogleCloudConnectorsV1Secret $clientSecret)
  {
    $this->clientSecret = $clientSecret;
  }
  
  public function getClientSecret()
  {
    return $this->clientSecret;
  }
  
  public function setEnablePkce($enablePkce)
  {
    $this->enablePkce = $enablePkce;
  }
  
  public function getEnablePkce()
  {
    return $this->enablePkce;
  }
  
  public function setPkceVerifier($pkceVerifier)
  {
    $this->pkceVerifier = $pkceVerifier;
  }
  
  public function getPkceVerifier()
  {
    return $this->pkceVerifier;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
  
  public function setScopes($scopes)
  {
    $this->scopes = $scopes;
  }
  
  public function getScopes()
  {
    return $this->scopes;
  }
}


class_alias(GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlow::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlow');

<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlowGoogleManaged extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $authCode;
  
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


class_alias(GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlowGoogleManaged::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigOauth2AuthCodeFlowGoogleManaged');

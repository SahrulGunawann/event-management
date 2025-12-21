<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1ExchangeOauthTokenRequest extends \Google\Model
{
  
  public $clientId;
  
  public $code;
  
  public $codeVerifier;
  
  public $grantType;
  
  public $redirectUri;
  
  public $refreshToken;
  
  public $scope;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setCodeVerifier($codeVerifier)
  {
    $this->codeVerifier = $codeVerifier;
  }
  
  public function getCodeVerifier()
  {
    return $this->codeVerifier;
  }
  
  public function setGrantType($grantType)
  {
    $this->grantType = $grantType;
  }
  
  public function getGrantType()
  {
    return $this->grantType;
  }
  
  public function setRedirectUri($redirectUri)
  {
    $this->redirectUri = $redirectUri;
  }
  
  public function getRedirectUri()
  {
    return $this->redirectUri;
  }
  
  public function setRefreshToken($refreshToken)
  {
    $this->refreshToken = $refreshToken;
  }
  
  public function getRefreshToken()
  {
    return $this->refreshToken;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GoogleIdentityStsV1ExchangeOauthTokenRequest::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1ExchangeOauthTokenRequest');

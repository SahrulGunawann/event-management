<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1ExchangeOauthTokenResponse extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "accessToken" => "access_token",
        "expiresIn" => "expires_in",
        "idToken" => "id_token",
        "refreshToken" => "refresh_token",
        "tokenType" => "token_type",
  ];
  
  public $accessToken;
  
  public $expiresIn;
  
  public $idToken;
  
  public $refreshToken;
  
  public $scope;
  
  public $tokenType;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setExpiresIn($expiresIn)
  {
    $this->expiresIn = $expiresIn;
  }
  
  public function getExpiresIn()
  {
    return $this->expiresIn;
  }
  
  public function setIdToken($idToken)
  {
    $this->idToken = $idToken;
  }
  
  public function getIdToken()
  {
    return $this->idToken;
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
  
  public function setTokenType($tokenType)
  {
    $this->tokenType = $tokenType;
  }
  
  public function getTokenType()
  {
    return $this->tokenType;
  }
}


class_alias(GoogleIdentityStsV1ExchangeOauthTokenResponse::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1ExchangeOauthTokenResponse');

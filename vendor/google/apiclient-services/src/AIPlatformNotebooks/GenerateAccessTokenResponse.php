<?php


namespace Google\Service\AIPlatformNotebooks;

class GenerateAccessTokenResponse extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "accessToken" => "access_token",
        "expiresIn" => "expires_in",
        "tokenType" => "token_type",
  ];
  
  public $accessToken;
  
  public $expiresIn;
  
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


class_alias(GenerateAccessTokenResponse::class, 'Google_Service_AIPlatformNotebooks_GenerateAccessTokenResponse');

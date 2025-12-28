<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1ExchangeTokenResponse extends \Google\Model
{
  protected $internal_gapi_mappings = [
        "accessBoundarySessionKey" => "access_boundary_session_key",
        "accessToken" => "access_token",
        "expiresIn" => "expires_in",
        "issuedTokenType" => "issued_token_type",
        "tokenType" => "token_type",
  ];
  
  public $accessBoundarySessionKey;
  
  public $accessToken;
  
  public $expiresIn;
  
  public $issuedTokenType;
  
  public $tokenType;

  
  public function setAccessBoundarySessionKey($accessBoundarySessionKey)
  {
    $this->accessBoundarySessionKey = $accessBoundarySessionKey;
  }
  
  public function getAccessBoundarySessionKey()
  {
    return $this->accessBoundarySessionKey;
  }
  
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
  
  public function setIssuedTokenType($issuedTokenType)
  {
    $this->issuedTokenType = $issuedTokenType;
  }
  
  public function getIssuedTokenType()
  {
    return $this->issuedTokenType;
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


class_alias(GoogleIdentityStsV1ExchangeTokenResponse::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1ExchangeTokenResponse');

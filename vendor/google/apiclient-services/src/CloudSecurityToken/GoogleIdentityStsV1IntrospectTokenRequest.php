<?php


namespace Google\Service\CloudSecurityToken;

class GoogleIdentityStsV1IntrospectTokenRequest extends \Google\Model
{
  
  public $token;
  
  public $tokenTypeHint;

  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
  
  public function setTokenTypeHint($tokenTypeHint)
  {
    $this->tokenTypeHint = $tokenTypeHint;
  }
  
  public function getTokenTypeHint()
  {
    return $this->tokenTypeHint;
  }
}


class_alias(GoogleIdentityStsV1IntrospectTokenRequest::class, 'Google_Service_CloudSecurityToken_GoogleIdentityStsV1IntrospectTokenRequest');

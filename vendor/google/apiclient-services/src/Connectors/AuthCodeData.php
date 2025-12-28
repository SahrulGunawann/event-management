<?php


namespace Google\Service\Connectors;

class AuthCodeData extends \Google\Collection
{
  protected $collection_key = 'scopes';
  
  public $authCode;
  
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


class_alias(AuthCodeData::class, 'Google_Service_Connectors_AuthCodeData');

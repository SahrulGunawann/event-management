<?php


namespace Google\Service\IdentityToolkit;

class CreateAuthUriResponse extends \Google\Collection
{
  protected $collection_key = 'signinMethods';
  
  public $allProviders;
  
  public $authUri;
  
  public $captchaRequired;
  
  public $forExistingProvider;
  
  public $kind;
  
  public $providerId;
  
  public $registered;
  
  public $sessionId;
  
  public $signinMethods;

  
  public function setAllProviders($allProviders)
  {
    $this->allProviders = $allProviders;
  }
  
  public function getAllProviders()
  {
    return $this->allProviders;
  }
  
  public function setAuthUri($authUri)
  {
    $this->authUri = $authUri;
  }
  
  public function getAuthUri()
  {
    return $this->authUri;
  }
  
  public function setCaptchaRequired($captchaRequired)
  {
    $this->captchaRequired = $captchaRequired;
  }
  
  public function getCaptchaRequired()
  {
    return $this->captchaRequired;
  }
  
  public function setForExistingProvider($forExistingProvider)
  {
    $this->forExistingProvider = $forExistingProvider;
  }
  
  public function getForExistingProvider()
  {
    return $this->forExistingProvider;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setProviderId($providerId)
  {
    $this->providerId = $providerId;
  }
  
  public function getProviderId()
  {
    return $this->providerId;
  }
  
  public function setRegistered($registered)
  {
    $this->registered = $registered;
  }
  
  public function getRegistered()
  {
    return $this->registered;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setSigninMethods($signinMethods)
  {
    $this->signinMethods = $signinMethods;
  }
  
  public function getSigninMethods()
  {
    return $this->signinMethods;
  }
}


class_alias(CreateAuthUriResponse::class, 'Google_Service_IdentityToolkit_CreateAuthUriResponse');

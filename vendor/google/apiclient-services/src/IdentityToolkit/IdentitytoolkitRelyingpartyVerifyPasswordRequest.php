<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartyVerifyPasswordRequest extends \Google\Model
{
  
  public $captchaChallenge;
  
  public $captchaResponse;
  
  public $delegatedProjectNumber;
  
  public $email;
  
  public $idToken;
  
  public $instanceId;
  
  public $password;
  
  public $pendingIdToken;
  
  public $returnSecureToken;
  
  public $tenantId;
  
  public $tenantProjectNumber;

  
  public function setCaptchaChallenge($captchaChallenge)
  {
    $this->captchaChallenge = $captchaChallenge;
  }
  
  public function getCaptchaChallenge()
  {
    return $this->captchaChallenge;
  }
  
  public function setCaptchaResponse($captchaResponse)
  {
    $this->captchaResponse = $captchaResponse;
  }
  
  public function getCaptchaResponse()
  {
    return $this->captchaResponse;
  }
  
  public function setDelegatedProjectNumber($delegatedProjectNumber)
  {
    $this->delegatedProjectNumber = $delegatedProjectNumber;
  }
  
  public function getDelegatedProjectNumber()
  {
    return $this->delegatedProjectNumber;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setIdToken($idToken)
  {
    $this->idToken = $idToken;
  }
  
  public function getIdToken()
  {
    return $this->idToken;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setPendingIdToken($pendingIdToken)
  {
    $this->pendingIdToken = $pendingIdToken;
  }
  
  public function getPendingIdToken()
  {
    return $this->pendingIdToken;
  }
  
  public function setReturnSecureToken($returnSecureToken)
  {
    $this->returnSecureToken = $returnSecureToken;
  }
  
  public function getReturnSecureToken()
  {
    return $this->returnSecureToken;
  }
  
  public function setTenantId($tenantId)
  {
    $this->tenantId = $tenantId;
  }
  
  public function getTenantId()
  {
    return $this->tenantId;
  }
  
  public function setTenantProjectNumber($tenantProjectNumber)
  {
    $this->tenantProjectNumber = $tenantProjectNumber;
  }
  
  public function getTenantProjectNumber()
  {
    return $this->tenantProjectNumber;
  }
}


class_alias(IdentitytoolkitRelyingpartyVerifyPasswordRequest::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartyVerifyPasswordRequest');

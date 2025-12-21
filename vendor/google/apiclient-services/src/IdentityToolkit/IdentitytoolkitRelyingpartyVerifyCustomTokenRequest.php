<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartyVerifyCustomTokenRequest extends \Google\Model
{
  
  public $delegatedProjectNumber;
  
  public $instanceId;
  
  public $returnSecureToken;
  
  public $token;

  
  public function setDelegatedProjectNumber($delegatedProjectNumber)
  {
    $this->delegatedProjectNumber = $delegatedProjectNumber;
  }
  
  public function getDelegatedProjectNumber()
  {
    return $this->delegatedProjectNumber;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setReturnSecureToken($returnSecureToken)
  {
    $this->returnSecureToken = $returnSecureToken;
  }
  
  public function getReturnSecureToken()
  {
    return $this->returnSecureToken;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(IdentitytoolkitRelyingpartyVerifyCustomTokenRequest::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartyVerifyCustomTokenRequest');

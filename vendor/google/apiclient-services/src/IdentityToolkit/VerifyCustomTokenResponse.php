<?php


namespace Google\Service\IdentityToolkit;

class VerifyCustomTokenResponse extends \Google\Model
{
  
  public $expiresIn;
  
  public $idToken;
  
  public $isNewUser;
  
  public $kind;
  
  public $refreshToken;

  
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
  
  public function setIsNewUser($isNewUser)
  {
    $this->isNewUser = $isNewUser;
  }
  
  public function getIsNewUser()
  {
    return $this->isNewUser;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRefreshToken($refreshToken)
  {
    $this->refreshToken = $refreshToken;
  }
  
  public function getRefreshToken()
  {
    return $this->refreshToken;
  }
}


class_alias(VerifyCustomTokenResponse::class, 'Google_Service_IdentityToolkit_VerifyCustomTokenResponse');

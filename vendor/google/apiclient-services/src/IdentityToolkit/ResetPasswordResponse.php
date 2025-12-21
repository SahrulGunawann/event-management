<?php


namespace Google\Service\IdentityToolkit;

class ResetPasswordResponse extends \Google\Model
{
  
  public $email;
  
  public $kind;
  
  public $newEmail;
  
  public $requestType;

  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNewEmail($newEmail)
  {
    $this->newEmail = $newEmail;
  }
  
  public function getNewEmail()
  {
    return $this->newEmail;
  }
  
  public function setRequestType($requestType)
  {
    $this->requestType = $requestType;
  }
  
  public function getRequestType()
  {
    return $this->requestType;
  }
}


class_alias(ResetPasswordResponse::class, 'Google_Service_IdentityToolkit_ResetPasswordResponse');

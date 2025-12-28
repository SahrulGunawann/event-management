<?php


namespace Google\Service\IdentityToolkit;

class GetOobConfirmationCodeResponse extends \Google\Model
{
  
  public $email;
  
  public $kind;
  
  public $oobCode;

  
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
  
  public function setOobCode($oobCode)
  {
    $this->oobCode = $oobCode;
  }
  
  public function getOobCode()
  {
    return $this->oobCode;
  }
}


class_alias(GetOobConfirmationCodeResponse::class, 'Google_Service_IdentityToolkit_GetOobConfirmationCodeResponse');

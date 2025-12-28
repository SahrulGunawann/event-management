<?php


namespace Google\Service\IdentityToolkit;

class IdentitytoolkitRelyingpartySendVerificationCodeResponse extends \Google\Model
{
  
  public $sessionInfo;

  
  public function setSessionInfo($sessionInfo)
  {
    $this->sessionInfo = $sessionInfo;
  }
  
  public function getSessionInfo()
  {
    return $this->sessionInfo;
  }
}


class_alias(IdentitytoolkitRelyingpartySendVerificationCodeResponse::class, 'Google_Service_IdentityToolkit_IdentitytoolkitRelyingpartySendVerificationCodeResponse');

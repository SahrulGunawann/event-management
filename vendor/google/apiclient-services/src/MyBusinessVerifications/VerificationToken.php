<?php


namespace Google\Service\MyBusinessVerifications;

class VerificationToken extends \Google\Model
{
  
  public $tokenString;

  
  public function setTokenString($tokenString)
  {
    $this->tokenString = $tokenString;
  }
  
  public function getTokenString()
  {
    return $this->tokenString;
  }
}


class_alias(VerificationToken::class, 'Google_Service_MyBusinessVerifications_VerificationToken');

<?php


namespace Google\Service\ShoppingContent;

class VerifyPhoneNumberResponse extends \Google\Model
{
  
  public $verifiedPhoneNumber;

  
  public function setVerifiedPhoneNumber($verifiedPhoneNumber)
  {
    $this->verifiedPhoneNumber = $verifiedPhoneNumber;
  }
  
  public function getVerifiedPhoneNumber()
  {
    return $this->verifiedPhoneNumber;
  }
}


class_alias(VerifyPhoneNumberResponse::class, 'Google_Service_ShoppingContent_VerifyPhoneNumberResponse');

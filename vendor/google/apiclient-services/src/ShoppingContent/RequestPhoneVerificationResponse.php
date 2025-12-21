<?php


namespace Google\Service\ShoppingContent;

class RequestPhoneVerificationResponse extends \Google\Model
{
  
  public $verificationId;

  
  public function setVerificationId($verificationId)
  {
    $this->verificationId = $verificationId;
  }
  
  public function getVerificationId()
  {
    return $this->verificationId;
  }
}


class_alias(RequestPhoneVerificationResponse::class, 'Google_Service_ShoppingContent_RequestPhoneVerificationResponse');

<?php


namespace Google\Service\MyBusinessVerifications;

class CompleteVerificationRequest extends \Google\Model
{
  
  public $pin;

  
  public function setPin($pin)
  {
    $this->pin = $pin;
  }
  
  public function getPin()
  {
    return $this->pin;
  }
}


class_alias(CompleteVerificationRequest::class, 'Google_Service_MyBusinessVerifications_CompleteVerificationRequest');

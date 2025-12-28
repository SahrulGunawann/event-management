<?php


namespace Google\Service\MyBusinessVerifications;

class Verify extends \Google\Model
{
  
  public $hasPendingVerification;

  
  public function setHasPendingVerification($hasPendingVerification)
  {
    $this->hasPendingVerification = $hasPendingVerification;
  }
  
  public function getHasPendingVerification()
  {
    return $this->hasPendingVerification;
  }
}


class_alias(Verify::class, 'Google_Service_MyBusinessVerifications_Verify');

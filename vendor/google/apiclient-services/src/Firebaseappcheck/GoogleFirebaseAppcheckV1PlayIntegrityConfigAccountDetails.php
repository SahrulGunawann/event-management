<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1PlayIntegrityConfigAccountDetails extends \Google\Model
{
  
  public $requireLicensed;

  
  public function setRequireLicensed($requireLicensed)
  {
    $this->requireLicensed = $requireLicensed;
  }
  
  public function getRequireLicensed()
  {
    return $this->requireLicensed;
  }
}


class_alias(GoogleFirebaseAppcheckV1PlayIntegrityConfigAccountDetails::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1PlayIntegrityConfigAccountDetails');

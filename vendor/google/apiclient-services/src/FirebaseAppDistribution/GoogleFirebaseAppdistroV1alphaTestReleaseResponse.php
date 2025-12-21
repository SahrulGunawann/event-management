<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1alphaTestReleaseResponse extends \Google\Model
{
  
  public $testMatrix;

  
  public function setTestMatrix($testMatrix)
  {
    $this->testMatrix = $testMatrix;
  }
  
  public function getTestMatrix()
  {
    return $this->testMatrix;
  }
}


class_alias(GoogleFirebaseAppdistroV1alphaTestReleaseResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1alphaTestReleaseResponse');

<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1BatchAddTestersResponse extends \Google\Collection
{
  protected $collection_key = 'testers';
  protected $testersType = GoogleFirebaseAppdistroV1Tester::class;
  protected $testersDataType = 'array';

  
  public function setTesters($testers)
  {
    $this->testers = $testers;
  }
  
  public function getTesters()
  {
    return $this->testers;
  }
}


class_alias(GoogleFirebaseAppdistroV1BatchAddTestersResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1BatchAddTestersResponse');

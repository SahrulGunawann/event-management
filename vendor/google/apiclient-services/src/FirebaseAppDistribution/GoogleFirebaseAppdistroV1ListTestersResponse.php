<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1ListTestersResponse extends \Google\Collection
{
  protected $collection_key = 'testers';
  
  public $nextPageToken;
  protected $testersType = GoogleFirebaseAppdistroV1Tester::class;
  protected $testersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTesters($testers)
  {
    $this->testers = $testers;
  }
  
  public function getTesters()
  {
    return $this->testers;
  }
}


class_alias(GoogleFirebaseAppdistroV1ListTestersResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1ListTestersResponse');

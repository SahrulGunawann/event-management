<?php


namespace Google\Service\Assuredworkloads;

class GoogleCloudAssuredworkloadsV1ListViolationsResponse extends \Google\Collection
{
  protected $collection_key = 'violations';
  
  public $nextPageToken;
  protected $violationsType = GoogleCloudAssuredworkloadsV1Violation::class;
  protected $violationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(GoogleCloudAssuredworkloadsV1ListViolationsResponse::class, 'Google_Service_Assuredworkloads_GoogleCloudAssuredworkloadsV1ListViolationsResponse');

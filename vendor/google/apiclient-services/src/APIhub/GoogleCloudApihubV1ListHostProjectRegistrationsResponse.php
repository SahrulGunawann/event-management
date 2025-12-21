<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ListHostProjectRegistrationsResponse extends \Google\Collection
{
  protected $collection_key = 'hostProjectRegistrations';
  protected $hostProjectRegistrationsType = GoogleCloudApihubV1HostProjectRegistration::class;
  protected $hostProjectRegistrationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setHostProjectRegistrations($hostProjectRegistrations)
  {
    $this->hostProjectRegistrations = $hostProjectRegistrations;
  }
  
  public function getHostProjectRegistrations()
  {
    return $this->hostProjectRegistrations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudApihubV1ListHostProjectRegistrationsResponse::class, 'Google_Service_APIhub_GoogleCloudApihubV1ListHostProjectRegistrationsResponse');

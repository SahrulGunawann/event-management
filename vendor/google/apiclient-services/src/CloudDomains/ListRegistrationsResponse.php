<?php


namespace Google\Service\CloudDomains;

class ListRegistrationsResponse extends \Google\Collection
{
  protected $collection_key = 'registrations';
  
  public $nextPageToken;
  protected $registrationsType = Registration::class;
  protected $registrationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRegistrations($registrations)
  {
    $this->registrations = $registrations;
  }
  
  public function getRegistrations()
  {
    return $this->registrations;
  }
}


class_alias(ListRegistrationsResponse::class, 'Google_Service_CloudDomains_ListRegistrationsResponse');

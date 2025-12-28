<?php


namespace Google\Service\APIManagement;

class ListApiObservationsResponse extends \Google\Collection
{
  protected $collection_key = 'apiObservations';
  protected $apiObservationsType = ApiObservation::class;
  protected $apiObservationsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApiObservations($apiObservations)
  {
    $this->apiObservations = $apiObservations;
  }
  
  public function getApiObservations()
  {
    return $this->apiObservations;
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


class_alias(ListApiObservationsResponse::class, 'Google_Service_APIManagement_ListApiObservationsResponse');

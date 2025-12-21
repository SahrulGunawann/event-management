<?php


namespace Google\Service\DataManager;

class RetrieveRequestStatusResponse extends \Google\Collection
{
  protected $collection_key = 'requestStatusPerDestination';
  protected $requestStatusPerDestinationType = RequestStatusPerDestination::class;
  protected $requestStatusPerDestinationDataType = 'array';

  
  public function setRequestStatusPerDestination($requestStatusPerDestination)
  {
    $this->requestStatusPerDestination = $requestStatusPerDestination;
  }
  
  public function getRequestStatusPerDestination()
  {
    return $this->requestStatusPerDestination;
  }
}


class_alias(RetrieveRequestStatusResponse::class, 'Google_Service_DataManager_RetrieveRequestStatusResponse');

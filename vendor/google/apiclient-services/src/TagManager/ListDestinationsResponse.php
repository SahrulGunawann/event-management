<?php


namespace Google\Service\TagManager;

class ListDestinationsResponse extends \Google\Collection
{
  protected $collection_key = 'destination';
  protected $destinationType = Destination::class;
  protected $destinationDataType = 'array';
  
  public $nextPageToken;

  
  public function setDestination($destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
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


class_alias(ListDestinationsResponse::class, 'Google_Service_TagManager_ListDestinationsResponse');

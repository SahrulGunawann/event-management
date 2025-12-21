<?php


namespace Google\Service\Networkconnectivity;

class ListDestinationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $destinationsType = Destination::class;
  protected $destinationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListDestinationsResponse::class, 'Google_Service_Networkconnectivity_ListDestinationsResponse');

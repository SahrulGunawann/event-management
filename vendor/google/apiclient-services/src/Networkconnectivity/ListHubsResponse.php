<?php


namespace Google\Service\Networkconnectivity;

class ListHubsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $hubsType = Hub::class;
  protected $hubsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setHubs($hubs)
  {
    $this->hubs = $hubs;
  }
  
  public function getHubs()
  {
    return $this->hubs;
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


class_alias(ListHubsResponse::class, 'Google_Service_Networkconnectivity_ListHubsResponse');

<?php


namespace Google\Service\AppHub;

class FindUnregisteredWorkloadsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $discoveredWorkloads;
  protected $discoveredWorkloadsType = DiscoveredWorkload::class;
  protected $discoveredWorkloadsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDiscoveredWorkloads($discoveredWorkloads)
  {
    $this->discoveredWorkloads = $discoveredWorkloads;
  }
  
  public function getDiscoveredWorkloads()
  {
    return $this->discoveredWorkloads;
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


class_alias(FindUnregisteredWorkloadsResponse::class, 'Google_Service_AppHub_FindUnregisteredWorkloadsResponse');

<?php


namespace Google\Service\VMwareEngine;

class ListDatastoresResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $datastoresType = Datastore::class;
  protected $datastoresDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setDatastores($datastores)
  {
    $this->datastores = $datastores;
  }
  
  public function getDatastores()
  {
    return $this->datastores;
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


class_alias(ListDatastoresResponse::class, 'Google_Service_VMwareEngine_ListDatastoresResponse');

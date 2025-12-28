<?php


namespace Google\Service\VMwareEngine;

class ListPrivateCloudsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $privateCloudsType = PrivateCloud::class;
  protected $privateCloudsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrivateClouds($privateClouds)
  {
    $this->privateClouds = $privateClouds;
  }
  
  public function getPrivateClouds()
  {
    return $this->privateClouds;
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


class_alias(ListPrivateCloudsResponse::class, 'Google_Service_VMwareEngine_ListPrivateCloudsResponse');

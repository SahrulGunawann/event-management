<?php


namespace Google\Service\GameServices;

class ListRealmsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $realmsType = Realm::class;
  protected $realmsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRealms($realms)
  {
    $this->realms = $realms;
  }
  
  public function getRealms()
  {
    return $this->realms;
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


class_alias(ListRealmsResponse::class, 'Google_Service_GameServices_ListRealmsResponse');

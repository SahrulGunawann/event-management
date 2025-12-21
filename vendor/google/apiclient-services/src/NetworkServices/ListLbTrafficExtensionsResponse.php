<?php


namespace Google\Service\NetworkServices;

class ListLbTrafficExtensionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $lbTrafficExtensionsType = LbTrafficExtension::class;
  protected $lbTrafficExtensionsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setLbTrafficExtensions($lbTrafficExtensions)
  {
    $this->lbTrafficExtensions = $lbTrafficExtensions;
  }
  
  public function getLbTrafficExtensions()
  {
    return $this->lbTrafficExtensions;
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


class_alias(ListLbTrafficExtensionsResponse::class, 'Google_Service_NetworkServices_ListLbTrafficExtensionsResponse');

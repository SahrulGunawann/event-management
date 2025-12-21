<?php


namespace Google\Service\Baremetalsolution;

class ListNfsSharesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $nfsSharesType = NfsShare::class;
  protected $nfsSharesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNfsShares($nfsShares)
  {
    $this->nfsShares = $nfsShares;
  }
  
  public function getNfsShares()
  {
    return $this->nfsShares;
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


class_alias(ListNfsSharesResponse::class, 'Google_Service_Baremetalsolution_ListNfsSharesResponse');

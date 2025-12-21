<?php


namespace Google\Service\OracleDatabase;

class ListOdbSubnetsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $odbSubnetsType = OdbSubnet::class;
  protected $odbSubnetsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOdbSubnets($odbSubnets)
  {
    $this->odbSubnets = $odbSubnets;
  }
  
  public function getOdbSubnets()
  {
    return $this->odbSubnets;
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


class_alias(ListOdbSubnetsResponse::class, 'Google_Service_OracleDatabase_ListOdbSubnetsResponse');

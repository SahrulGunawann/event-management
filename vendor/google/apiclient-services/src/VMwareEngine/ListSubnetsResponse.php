<?php


namespace Google\Service\VMwareEngine;

class ListSubnetsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $subnetsType = Subnet::class;
  protected $subnetsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSubnets($subnets)
  {
    $this->subnets = $subnets;
  }
  
  public function getSubnets()
  {
    return $this->subnets;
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


class_alias(ListSubnetsResponse::class, 'Google_Service_VMwareEngine_ListSubnetsResponse');

<?php


namespace Google\Service\CloudDeploy;

class ListTargetsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $targetsType = Target::class;
  protected $targetsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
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


class_alias(ListTargetsResponse::class, 'Google_Service_CloudDeploy_ListTargetsResponse');

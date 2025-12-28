<?php


namespace Google\Service\SaaSServiceManagement;

class ListRolloutsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $rolloutsType = Rollout::class;
  protected $rolloutsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRollouts($rollouts)
  {
    $this->rollouts = $rollouts;
  }
  
  public function getRollouts()
  {
    return $this->rollouts;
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


class_alias(ListRolloutsResponse::class, 'Google_Service_SaaSServiceManagement_ListRolloutsResponse');

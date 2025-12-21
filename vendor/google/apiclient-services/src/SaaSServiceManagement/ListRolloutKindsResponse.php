<?php


namespace Google\Service\SaaSServiceManagement;

class ListRolloutKindsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $rolloutKindsType = RolloutKind::class;
  protected $rolloutKindsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRolloutKinds($rolloutKinds)
  {
    $this->rolloutKinds = $rolloutKinds;
  }
  
  public function getRolloutKinds()
  {
    return $this->rolloutKinds;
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


class_alias(ListRolloutKindsResponse::class, 'Google_Service_SaaSServiceManagement_ListRolloutKindsResponse');

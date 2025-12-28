<?php


namespace Google\Service\ServiceManagement;

class ListServiceRolloutsResponse extends \Google\Collection
{
  protected $collection_key = 'rollouts';
  
  public $nextPageToken;
  protected $rolloutsType = Rollout::class;
  protected $rolloutsDataType = 'array';

  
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
}


class_alias(ListServiceRolloutsResponse::class, 'Google_Service_ServiceManagement_ListServiceRolloutsResponse');

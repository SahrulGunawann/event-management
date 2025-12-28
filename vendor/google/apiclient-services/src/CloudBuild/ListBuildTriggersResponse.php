<?php


namespace Google\Service\CloudBuild;

class ListBuildTriggersResponse extends \Google\Collection
{
  protected $collection_key = 'triggers';
  
  public $nextPageToken;
  protected $triggersType = BuildTrigger::class;
  protected $triggersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTriggers($triggers)
  {
    $this->triggers = $triggers;
  }
  
  public function getTriggers()
  {
    return $this->triggers;
  }
}


class_alias(ListBuildTriggersResponse::class, 'Google_Service_CloudBuild_ListBuildTriggersResponse');

<?php


namespace Google\Service\TagManager;

class ListTriggersResponse extends \Google\Collection
{
  protected $collection_key = 'trigger';
  
  public $nextPageToken;
  protected $triggerType = Trigger::class;
  protected $triggerDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
}


class_alias(ListTriggersResponse::class, 'Google_Service_TagManager_ListTriggersResponse');

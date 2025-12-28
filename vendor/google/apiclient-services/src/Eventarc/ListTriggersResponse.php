<?php


namespace Google\Service\Eventarc;

class ListTriggersResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $triggersType = Trigger::class;
  protected $triggersDataType = 'array';
  
  public $unreachable;

  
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
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListTriggersResponse::class, 'Google_Service_Eventarc_ListTriggersResponse');

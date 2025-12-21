<?php


namespace Google\Service\DisplayVideo;

class ListManualTriggersResponse extends \Google\Collection
{
  protected $collection_key = 'manualTriggers';
  protected $manualTriggersType = ManualTrigger::class;
  protected $manualTriggersDataType = 'array';
  
  public $nextPageToken;

  
  public function setManualTriggers($manualTriggers)
  {
    $this->manualTriggers = $manualTriggers;
  }
  
  public function getManualTriggers()
  {
    return $this->manualTriggers;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListManualTriggersResponse::class, 'Google_Service_DisplayVideo_ListManualTriggersResponse');

<?php


namespace Google\Service\Monitoring;

class ListSnoozesResponse extends \Google\Collection
{
  protected $collection_key = 'snoozes';
  
  public $nextPageToken;
  protected $snoozesType = Snooze::class;
  protected $snoozesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSnoozes($snoozes)
  {
    $this->snoozes = $snoozes;
  }
  
  public function getSnoozes()
  {
    return $this->snoozes;
  }
}


class_alias(ListSnoozesResponse::class, 'Google_Service_Monitoring_ListSnoozesResponse');

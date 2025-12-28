<?php


namespace Google\Service\AIPlatformNotebooks;

class ListSchedulesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $schedulesType = Schedule::class;
  protected $schedulesDataType = 'array';
  public $schedules = [];
  
  public $unreachable = [];

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSchedules($schedules)
  {
    $this->schedules = $schedules;
  }
  
  public function getSchedules()
  {
    return $this->schedules;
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


class_alias(ListSchedulesResponse::class, 'Google_Service_AIPlatformNotebooks_ListSchedulesResponse');

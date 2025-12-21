<?php


namespace Google\Service\YouTube;

class LiveBroadcastMonetizationDetails extends \Google\Model
{
  protected $cuepointScheduleType = CuepointSchedule::class;
  protected $cuepointScheduleDataType = '';

  
  public function setCuepointSchedule(CuepointSchedule $cuepointSchedule)
  {
    $this->cuepointSchedule = $cuepointSchedule;
  }
  
  public function getCuepointSchedule()
  {
    return $this->cuepointSchedule;
  }
}


class_alias(LiveBroadcastMonetizationDetails::class, 'Google_Service_YouTube_LiveBroadcastMonetizationDetails');

<?php


namespace Google\Service\AdExchangeBuyerII;

class RealtimeTimeRange extends \Google\Model
{
  
  public $startTimestamp;

  
  public function setStartTimestamp($startTimestamp)
  {
    $this->startTimestamp = $startTimestamp;
  }
  
  public function getStartTimestamp()
  {
    return $this->startTimestamp;
  }
}


class_alias(RealtimeTimeRange::class, 'Google_Service_AdExchangeBuyerII_RealtimeTimeRange');

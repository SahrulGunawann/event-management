<?php


namespace Google\Service\YouTube;

class LiveBroadcastStatistics extends \Google\Model
{
  
  public $concurrentViewers;

  
  public function setConcurrentViewers($concurrentViewers)
  {
    $this->concurrentViewers = $concurrentViewers;
  }
  
  public function getConcurrentViewers()
  {
    return $this->concurrentViewers;
  }
}


class_alias(LiveBroadcastStatistics::class, 'Google_Service_YouTube_LiveBroadcastStatistics');

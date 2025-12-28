<?php


namespace Google\Service\CloudSearch;

class YouTubeBroadcastSessionInfo extends \Google\Model
{
  protected $broadcastStatsType = YouTubeBroadcastStats::class;
  protected $broadcastStatsDataType = '';
  protected $sessionStateInfoType = SessionStateInfo::class;
  protected $sessionStateInfoDataType = '';
  
  public $youTubeBroadcastSessionId;
  protected $youTubeLiveBroadcastEventType = YouTubeLiveBroadcastEvent::class;
  protected $youTubeLiveBroadcastEventDataType = '';

  
  public function setBroadcastStats(YouTubeBroadcastStats $broadcastStats)
  {
    $this->broadcastStats = $broadcastStats;
  }
  
  public function getBroadcastStats()
  {
    return $this->broadcastStats;
  }
  
  public function setSessionStateInfo(SessionStateInfo $sessionStateInfo)
  {
    $this->sessionStateInfo = $sessionStateInfo;
  }
  
  public function getSessionStateInfo()
  {
    return $this->sessionStateInfo;
  }
  
  public function setYouTubeBroadcastSessionId($youTubeBroadcastSessionId)
  {
    $this->youTubeBroadcastSessionId = $youTubeBroadcastSessionId;
  }
  
  public function getYouTubeBroadcastSessionId()
  {
    return $this->youTubeBroadcastSessionId;
  }
  
  public function setYouTubeLiveBroadcastEvent(YouTubeLiveBroadcastEvent $youTubeLiveBroadcastEvent)
  {
    $this->youTubeLiveBroadcastEvent = $youTubeLiveBroadcastEvent;
  }
  
  public function getYouTubeLiveBroadcastEvent()
  {
    return $this->youTubeLiveBroadcastEvent;
  }
}


class_alias(YouTubeBroadcastSessionInfo::class, 'Google_Service_CloudSearch_YouTubeBroadcastSessionInfo');

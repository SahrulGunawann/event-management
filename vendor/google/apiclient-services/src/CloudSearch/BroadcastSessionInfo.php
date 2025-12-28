<?php


namespace Google\Service\CloudSearch;

class BroadcastSessionInfo extends \Google\Model
{
  
  public $broadcastSessionId;
  protected $broadcastStatsType = BroadcastStats::class;
  protected $broadcastStatsDataType = '';
  
  public $ingestionId;
  protected $sessionStateInfoType = SessionStateInfo::class;
  protected $sessionStateInfoDataType = '';

  
  public function setBroadcastSessionId($broadcastSessionId)
  {
    $this->broadcastSessionId = $broadcastSessionId;
  }
  
  public function getBroadcastSessionId()
  {
    return $this->broadcastSessionId;
  }
  
  public function setBroadcastStats(BroadcastStats $broadcastStats)
  {
    $this->broadcastStats = $broadcastStats;
  }
  
  public function getBroadcastStats()
  {
    return $this->broadcastStats;
  }
  
  public function setIngestionId($ingestionId)
  {
    $this->ingestionId = $ingestionId;
  }
  
  public function getIngestionId()
  {
    return $this->ingestionId;
  }
  
  public function setSessionStateInfo(SessionStateInfo $sessionStateInfo)
  {
    $this->sessionStateInfo = $sessionStateInfo;
  }
  
  public function getSessionStateInfo()
  {
    return $this->sessionStateInfo;
  }
}


class_alias(BroadcastSessionInfo::class, 'Google_Service_CloudSearch_BroadcastSessionInfo');

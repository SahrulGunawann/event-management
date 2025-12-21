<?php


namespace Google\Service\CloudSearch;

class StreamingSessionInfo extends \Google\Model
{
  
  public $applicationType;
  protected $latestSessionEventType = SessionEvent::class;
  protected $latestSessionEventDataType = '';
  
  public $ownerDisplayName;
  
  public $sessionId;
  
  public $status;
  
  public $trainingEnabled;
  
  public $viewerAccessPolicy;
  protected $viewerStatsType = StreamViewerStats::class;
  protected $viewerStatsDataType = '';

  
  public function setApplicationType($applicationType)
  {
    $this->applicationType = $applicationType;
  }
  
  public function getApplicationType()
  {
    return $this->applicationType;
  }
  
  public function setLatestSessionEvent(SessionEvent $latestSessionEvent)
  {
    $this->latestSessionEvent = $latestSessionEvent;
  }
  
  public function getLatestSessionEvent()
  {
    return $this->latestSessionEvent;
  }
  
  public function setOwnerDisplayName($ownerDisplayName)
  {
    $this->ownerDisplayName = $ownerDisplayName;
  }
  
  public function getOwnerDisplayName()
  {
    return $this->ownerDisplayName;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTrainingEnabled($trainingEnabled)
  {
    $this->trainingEnabled = $trainingEnabled;
  }
  
  public function getTrainingEnabled()
  {
    return $this->trainingEnabled;
  }
  
  public function setViewerAccessPolicy($viewerAccessPolicy)
  {
    $this->viewerAccessPolicy = $viewerAccessPolicy;
  }
  
  public function getViewerAccessPolicy()
  {
    return $this->viewerAccessPolicy;
  }
  
  public function setViewerStats(StreamViewerStats $viewerStats)
  {
    $this->viewerStats = $viewerStats;
  }
  
  public function getViewerStats()
  {
    return $this->viewerStats;
  }
}


class_alias(StreamingSessionInfo::class, 'Google_Service_CloudSearch_StreamingSessionInfo');

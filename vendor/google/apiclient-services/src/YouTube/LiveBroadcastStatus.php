<?php


namespace Google\Service\YouTube;

class LiveBroadcastStatus extends \Google\Model
{
  
  public const LIFE_CYCLE_STATUS_lifeCycleStatusUnspecified = 'lifeCycleStatusUnspecified';
  
  public const LIFE_CYCLE_STATUS_created = 'created';
  
  public const LIFE_CYCLE_STATUS_ready = 'ready';
  
  public const LIFE_CYCLE_STATUS_testing = 'testing';
  
  public const LIFE_CYCLE_STATUS_live = 'live';
  
  public const LIFE_CYCLE_STATUS_complete = 'complete';
  
  public const LIFE_CYCLE_STATUS_revoked = 'revoked';
  
  public const LIFE_CYCLE_STATUS_testStarting = 'testStarting';
  
  public const LIFE_CYCLE_STATUS_liveStarting = 'liveStarting';
  public const LIVE_BROADCAST_PRIORITY_liveBroadcastPriorityUnspecified = 'liveBroadcastPriorityUnspecified';
  
  public const LIVE_BROADCAST_PRIORITY_low = 'low';
  
  public const LIVE_BROADCAST_PRIORITY_normal = 'normal';
  
  public const LIVE_BROADCAST_PRIORITY_high = 'high';
  public const PRIVACY_STATUS_public = 'public';
  public const PRIVACY_STATUS_unlisted = 'unlisted';
  public const PRIVACY_STATUS_private = 'private';
  
  public const RECORDING_STATUS_liveBroadcastRecordingStatusUnspecified = 'liveBroadcastRecordingStatusUnspecified';
  
  public const RECORDING_STATUS_notRecording = 'notRecording';
  
  public const RECORDING_STATUS_recording = 'recording';
  
  public const RECORDING_STATUS_recorded = 'recorded';
  
  public $lifeCycleStatus;
  
  public $liveBroadcastPriority;
  
  public $madeForKids;
  
  public $privacyStatus;
  
  public $recordingStatus;
  
  public $selfDeclaredMadeForKids;

  
  public function setLifeCycleStatus($lifeCycleStatus)
  {
    $this->lifeCycleStatus = $lifeCycleStatus;
  }
  
  public function getLifeCycleStatus()
  {
    return $this->lifeCycleStatus;
  }
  
  public function setLiveBroadcastPriority($liveBroadcastPriority)
  {
    $this->liveBroadcastPriority = $liveBroadcastPriority;
  }
  
  public function getLiveBroadcastPriority()
  {
    return $this->liveBroadcastPriority;
  }
  
  public function setMadeForKids($madeForKids)
  {
    $this->madeForKids = $madeForKids;
  }
  
  public function getMadeForKids()
  {
    return $this->madeForKids;
  }
  
  public function setPrivacyStatus($privacyStatus)
  {
    $this->privacyStatus = $privacyStatus;
  }
  
  public function getPrivacyStatus()
  {
    return $this->privacyStatus;
  }
  
  public function setRecordingStatus($recordingStatus)
  {
    $this->recordingStatus = $recordingStatus;
  }
  
  public function getRecordingStatus()
  {
    return $this->recordingStatus;
  }
  
  public function setSelfDeclaredMadeForKids($selfDeclaredMadeForKids)
  {
    $this->selfDeclaredMadeForKids = $selfDeclaredMadeForKids;
  }
  
  public function getSelfDeclaredMadeForKids()
  {
    return $this->selfDeclaredMadeForKids;
  }
}


class_alias(LiveBroadcastStatus::class, 'Google_Service_YouTube_LiveBroadcastStatus');

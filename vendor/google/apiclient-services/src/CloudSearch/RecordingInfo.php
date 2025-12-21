<?php


namespace Google\Service\CloudSearch;

class RecordingInfo extends \Google\Model
{
  protected $latestRecordingEventType = RecordingEvent::class;
  protected $latestRecordingEventDataType = '';
  
  public $ownerDisplayName;
  
  public $producerDeviceId;
  
  public $recordingApplicationType;
  
  public $recordingId;
  
  public $recordingStatus;

  
  public function setLatestRecordingEvent(RecordingEvent $latestRecordingEvent)
  {
    $this->latestRecordingEvent = $latestRecordingEvent;
  }
  
  public function getLatestRecordingEvent()
  {
    return $this->latestRecordingEvent;
  }
  
  public function setOwnerDisplayName($ownerDisplayName)
  {
    $this->ownerDisplayName = $ownerDisplayName;
  }
  
  public function getOwnerDisplayName()
  {
    return $this->ownerDisplayName;
  }
  
  public function setProducerDeviceId($producerDeviceId)
  {
    $this->producerDeviceId = $producerDeviceId;
  }
  
  public function getProducerDeviceId()
  {
    return $this->producerDeviceId;
  }
  
  public function setRecordingApplicationType($recordingApplicationType)
  {
    $this->recordingApplicationType = $recordingApplicationType;
  }
  
  public function getRecordingApplicationType()
  {
    return $this->recordingApplicationType;
  }
  
  public function setRecordingId($recordingId)
  {
    $this->recordingId = $recordingId;
  }
  
  public function getRecordingId()
  {
    return $this->recordingId;
  }
  
  public function setRecordingStatus($recordingStatus)
  {
    $this->recordingStatus = $recordingStatus;
  }
  
  public function getRecordingStatus()
  {
    return $this->recordingStatus;
  }
}


class_alias(RecordingInfo::class, 'Google_Service_CloudSearch_RecordingInfo');

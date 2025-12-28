<?php


namespace Google\Service\CloudSearch;

class RecordingSessionInfo extends \Google\Model
{
  
  public $ownerEmail;
  
  public $recordingSessionId;
  protected $sessionStateInfoType = SessionStateInfo::class;
  protected $sessionStateInfoDataType = '';

  
  public function setOwnerEmail($ownerEmail)
  {
    $this->ownerEmail = $ownerEmail;
  }
  
  public function getOwnerEmail()
  {
    return $this->ownerEmail;
  }
  
  public function setRecordingSessionId($recordingSessionId)
  {
    $this->recordingSessionId = $recordingSessionId;
  }
  
  public function getRecordingSessionId()
  {
    return $this->recordingSessionId;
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


class_alias(RecordingSessionInfo::class, 'Google_Service_CloudSearch_RecordingSessionInfo');

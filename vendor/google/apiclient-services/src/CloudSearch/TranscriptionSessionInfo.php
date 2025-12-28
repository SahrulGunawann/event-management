<?php


namespace Google\Service\CloudSearch;

class TranscriptionSessionInfo extends \Google\Model
{
  protected $sessionStateInfoType = SessionStateInfo::class;
  protected $sessionStateInfoDataType = '';
  
  public $transcriptionSessionId;

  
  public function setSessionStateInfo(SessionStateInfo $sessionStateInfo)
  {
    $this->sessionStateInfo = $sessionStateInfo;
  }
  
  public function getSessionStateInfo()
  {
    return $this->sessionStateInfo;
  }
  
  public function setTranscriptionSessionId($transcriptionSessionId)
  {
    $this->transcriptionSessionId = $transcriptionSessionId;
  }
  
  public function getTranscriptionSessionId()
  {
    return $this->transcriptionSessionId;
  }
}


class_alias(TranscriptionSessionInfo::class, 'Google_Service_CloudSearch_TranscriptionSessionInfo');

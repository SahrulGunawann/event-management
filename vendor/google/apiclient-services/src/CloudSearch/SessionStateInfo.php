<?php


namespace Google\Service\CloudSearch;

class SessionStateInfo extends \Google\Model
{
  protected $ackInfoType = AckInfo::class;
  protected $ackInfoDataType = '';
  protected $languageConfigType = LanguageConfig::class;
  protected $languageConfigDataType = '';
  
  public $lastActorDeviceId;
  
  public $maxEndTime;
  
  public $sessionState;
  
  public $sessionStopReason;

  
  public function setAckInfo(AckInfo $ackInfo)
  {
    $this->ackInfo = $ackInfo;
  }
  
  public function getAckInfo()
  {
    return $this->ackInfo;
  }
  
  public function setLanguageConfig(LanguageConfig $languageConfig)
  {
    $this->languageConfig = $languageConfig;
  }
  
  public function getLanguageConfig()
  {
    return $this->languageConfig;
  }
  
  public function setLastActorDeviceId($lastActorDeviceId)
  {
    $this->lastActorDeviceId = $lastActorDeviceId;
  }
  
  public function getLastActorDeviceId()
  {
    return $this->lastActorDeviceId;
  }
  
  public function setMaxEndTime($maxEndTime)
  {
    $this->maxEndTime = $maxEndTime;
  }
  
  public function getMaxEndTime()
  {
    return $this->maxEndTime;
  }
  
  public function setSessionState($sessionState)
  {
    $this->sessionState = $sessionState;
  }
  
  public function getSessionState()
  {
    return $this->sessionState;
  }
  
  public function setSessionStopReason($sessionStopReason)
  {
    $this->sessionStopReason = $sessionStopReason;
  }
  
  public function getSessionStopReason()
  {
    return $this->sessionStopReason;
  }
}


class_alias(SessionStateInfo::class, 'Google_Service_CloudSearch_SessionStateInfo');

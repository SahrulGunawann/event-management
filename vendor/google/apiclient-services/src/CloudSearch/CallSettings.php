<?php


namespace Google\Service\CloudSearch;

class CallSettings extends \Google\Model
{
  
  public $accessLock;
  
  public $accessType;
  
  public $allowJoiningBeforeHost;
  
  public $attendanceReportEnabled;
  
  public $audioLock;
  
  public $chatLock;
  
  public $coActivityLock;
  
  public $cseEnabled;
  
  public $moderationEnabled;
  
  public $presentLock;
  
  public $reactionsLock;
  
  public $videoLock;

  
  public function setAccessLock($accessLock)
  {
    $this->accessLock = $accessLock;
  }
  
  public function getAccessLock()
  {
    return $this->accessLock;
  }
  
  public function setAccessType($accessType)
  {
    $this->accessType = $accessType;
  }
  
  public function getAccessType()
  {
    return $this->accessType;
  }
  
  public function setAllowJoiningBeforeHost($allowJoiningBeforeHost)
  {
    $this->allowJoiningBeforeHost = $allowJoiningBeforeHost;
  }
  
  public function getAllowJoiningBeforeHost()
  {
    return $this->allowJoiningBeforeHost;
  }
  
  public function setAttendanceReportEnabled($attendanceReportEnabled)
  {
    $this->attendanceReportEnabled = $attendanceReportEnabled;
  }
  
  public function getAttendanceReportEnabled()
  {
    return $this->attendanceReportEnabled;
  }
  
  public function setAudioLock($audioLock)
  {
    $this->audioLock = $audioLock;
  }
  
  public function getAudioLock()
  {
    return $this->audioLock;
  }
  
  public function setChatLock($chatLock)
  {
    $this->chatLock = $chatLock;
  }
  
  public function getChatLock()
  {
    return $this->chatLock;
  }
  
  public function setCoActivityLock($coActivityLock)
  {
    $this->coActivityLock = $coActivityLock;
  }
  
  public function getCoActivityLock()
  {
    return $this->coActivityLock;
  }
  
  public function setCseEnabled($cseEnabled)
  {
    $this->cseEnabled = $cseEnabled;
  }
  
  public function getCseEnabled()
  {
    return $this->cseEnabled;
  }
  
  public function setModerationEnabled($moderationEnabled)
  {
    $this->moderationEnabled = $moderationEnabled;
  }
  
  public function getModerationEnabled()
  {
    return $this->moderationEnabled;
  }
  
  public function setPresentLock($presentLock)
  {
    $this->presentLock = $presentLock;
  }
  
  public function getPresentLock()
  {
    return $this->presentLock;
  }
  
  public function setReactionsLock($reactionsLock)
  {
    $this->reactionsLock = $reactionsLock;
  }
  
  public function getReactionsLock()
  {
    return $this->reactionsLock;
  }
  
  public function setVideoLock($videoLock)
  {
    $this->videoLock = $videoLock;
  }
  
  public function getVideoLock()
  {
    return $this->videoLock;
  }
}


class_alias(CallSettings::class, 'Google_Service_CloudSearch_CallSettings');

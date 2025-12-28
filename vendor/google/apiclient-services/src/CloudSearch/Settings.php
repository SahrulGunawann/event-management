<?php


namespace Google\Service\CloudSearch;

class Settings extends \Google\Model
{
  
  public $accessLock;
  
  public $accessType;
  
  public $allowJoiningBeforeHost;
  
  public $attendanceReportEnabled;
  
  public $chatLock;
  
  public $coActivityLock;
  
  public $cohostArtifactSharingEnabled;
  
  public $cseEnabled;
  
  public $defaultAsViewer;
  
  public $moderationEnabled;
  
  public $presentLock;
  
  public $reactionsLock;

  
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
  
  public function setCohostArtifactSharingEnabled($cohostArtifactSharingEnabled)
  {
    $this->cohostArtifactSharingEnabled = $cohostArtifactSharingEnabled;
  }
  
  public function getCohostArtifactSharingEnabled()
  {
    return $this->cohostArtifactSharingEnabled;
  }
  
  public function setCseEnabled($cseEnabled)
  {
    $this->cseEnabled = $cseEnabled;
  }
  
  public function getCseEnabled()
  {
    return $this->cseEnabled;
  }
  
  public function setDefaultAsViewer($defaultAsViewer)
  {
    $this->defaultAsViewer = $defaultAsViewer;
  }
  
  public function getDefaultAsViewer()
  {
    return $this->defaultAsViewer;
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
}


class_alias(Settings::class, 'Google_Service_CloudSearch_Settings');

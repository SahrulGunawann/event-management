<?php


namespace Google\Service\AdMob;

class App extends \Google\Model
{
  
  public const APP_APPROVAL_STATE_APP_APPROVAL_STATE_UNSPECIFIED = 'APP_APPROVAL_STATE_UNSPECIFIED';
  
  public const APP_APPROVAL_STATE_ACTION_REQUIRED = 'ACTION_REQUIRED';
  
  public const APP_APPROVAL_STATE_IN_REVIEW = 'IN_REVIEW';
  
  public const APP_APPROVAL_STATE_APPROVED = 'APPROVED';
  
  public $appApprovalState;
  
  public $appId;
  protected $linkedAppInfoType = AppLinkedAppInfo::class;
  protected $linkedAppInfoDataType = '';
  protected $manualAppInfoType = AppManualAppInfo::class;
  protected $manualAppInfoDataType = '';
  
  public $name;
  
  public $platform;

  
  public function setAppApprovalState($appApprovalState)
  {
    $this->appApprovalState = $appApprovalState;
  }
  
  public function getAppApprovalState()
  {
    return $this->appApprovalState;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setLinkedAppInfo(AppLinkedAppInfo $linkedAppInfo)
  {
    $this->linkedAppInfo = $linkedAppInfo;
  }
  
  public function getLinkedAppInfo()
  {
    return $this->linkedAppInfo;
  }
  
  public function setManualAppInfo(AppManualAppInfo $manualAppInfo)
  {
    $this->manualAppInfo = $manualAppInfo;
  }
  
  public function getManualAppInfo()
  {
    return $this->manualAppInfo;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPlatform($platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
}


class_alias(App::class, 'Google_Service_AdMob_App');

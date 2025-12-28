<?php


namespace Google\Service\AndroidManagement;

class Command extends \Google\Collection
{
  
  public const ERROR_CODE_COMMAND_ERROR_CODE_UNSPECIFIED = 'COMMAND_ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_UNKNOWN = 'UNKNOWN';
  
  public const ERROR_CODE_API_LEVEL = 'API_LEVEL';
  
  public const ERROR_CODE_MANAGEMENT_MODE = 'MANAGEMENT_MODE';
  
  public const ERROR_CODE_INVALID_VALUE = 'INVALID_VALUE';
  
  public const ERROR_CODE_UNSUPPORTED = 'UNSUPPORTED';
  
  public const TYPE_COMMAND_TYPE_UNSPECIFIED = 'COMMAND_TYPE_UNSPECIFIED';
  
  public const TYPE_LOCK = 'LOCK';
  
  public const TYPE_RESET_PASSWORD = 'RESET_PASSWORD';
  
  public const TYPE_REBOOT = 'REBOOT';
  
  public const TYPE_RELINQUISH_OWNERSHIP = 'RELINQUISH_OWNERSHIP';
  
  public const TYPE_CLEAR_APP_DATA = 'CLEAR_APP_DATA';
  
  public const TYPE_START_LOST_MODE = 'START_LOST_MODE';
  
  public const TYPE_STOP_LOST_MODE = 'STOP_LOST_MODE';
  
  public const TYPE_ADD_ESIM = 'ADD_ESIM';
  
  public const TYPE_REMOVE_ESIM = 'REMOVE_ESIM';
  
  public const TYPE_REQUEST_DEVICE_INFO = 'REQUEST_DEVICE_INFO';
  
  public const TYPE_WIPE = 'WIPE';
  protected $collection_key = 'resetPasswordFlags';
  protected $addEsimParamsType = AddEsimParams::class;
  protected $addEsimParamsDataType = '';
  protected $clearAppsDataParamsType = ClearAppsDataParams::class;
  protected $clearAppsDataParamsDataType = '';
  protected $clearAppsDataStatusType = ClearAppsDataStatus::class;
  protected $clearAppsDataStatusDataType = '';
  
  public $createTime;
  
  public $duration;
  
  public $errorCode;
  protected $esimStatusType = EsimCommandStatus::class;
  protected $esimStatusDataType = '';
  
  public $newPassword;
  protected $removeEsimParamsType = RemoveEsimParams::class;
  protected $removeEsimParamsDataType = '';
  protected $requestDeviceInfoParamsType = RequestDeviceInfoParams::class;
  protected $requestDeviceInfoParamsDataType = '';
  protected $requestDeviceInfoStatusType = RequestDeviceInfoStatus::class;
  protected $requestDeviceInfoStatusDataType = '';
  
  public $resetPasswordFlags;
  protected $startLostModeParamsType = StartLostModeParams::class;
  protected $startLostModeParamsDataType = '';
  protected $startLostModeStatusType = StartLostModeStatus::class;
  protected $startLostModeStatusDataType = '';
  protected $stopLostModeParamsType = StopLostModeParams::class;
  protected $stopLostModeParamsDataType = '';
  protected $stopLostModeStatusType = StopLostModeStatus::class;
  protected $stopLostModeStatusDataType = '';
  
  public $type;
  
  public $userName;
  protected $wipeParamsType = WipeParams::class;
  protected $wipeParamsDataType = '';

  
  public function setAddEsimParams(AddEsimParams $addEsimParams)
  {
    $this->addEsimParams = $addEsimParams;
  }
  
  public function getAddEsimParams()
  {
    return $this->addEsimParams;
  }
  
  public function setClearAppsDataParams(ClearAppsDataParams $clearAppsDataParams)
  {
    $this->clearAppsDataParams = $clearAppsDataParams;
  }
  
  public function getClearAppsDataParams()
  {
    return $this->clearAppsDataParams;
  }
  
  public function setClearAppsDataStatus(ClearAppsDataStatus $clearAppsDataStatus)
  {
    $this->clearAppsDataStatus = $clearAppsDataStatus;
  }
  
  public function getClearAppsDataStatus()
  {
    return $this->clearAppsDataStatus;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setEsimStatus(EsimCommandStatus $esimStatus)
  {
    $this->esimStatus = $esimStatus;
  }
  
  public function getEsimStatus()
  {
    return $this->esimStatus;
  }
  
  public function setNewPassword($newPassword)
  {
    $this->newPassword = $newPassword;
  }
  
  public function getNewPassword()
  {
    return $this->newPassword;
  }
  
  public function setRemoveEsimParams(RemoveEsimParams $removeEsimParams)
  {
    $this->removeEsimParams = $removeEsimParams;
  }
  
  public function getRemoveEsimParams()
  {
    return $this->removeEsimParams;
  }
  
  public function setRequestDeviceInfoParams(RequestDeviceInfoParams $requestDeviceInfoParams)
  {
    $this->requestDeviceInfoParams = $requestDeviceInfoParams;
  }
  
  public function getRequestDeviceInfoParams()
  {
    return $this->requestDeviceInfoParams;
  }
  
  public function setRequestDeviceInfoStatus(RequestDeviceInfoStatus $requestDeviceInfoStatus)
  {
    $this->requestDeviceInfoStatus = $requestDeviceInfoStatus;
  }
  
  public function getRequestDeviceInfoStatus()
  {
    return $this->requestDeviceInfoStatus;
  }
  
  public function setResetPasswordFlags($resetPasswordFlags)
  {
    $this->resetPasswordFlags = $resetPasswordFlags;
  }
  
  public function getResetPasswordFlags()
  {
    return $this->resetPasswordFlags;
  }
  
  public function setStartLostModeParams(StartLostModeParams $startLostModeParams)
  {
    $this->startLostModeParams = $startLostModeParams;
  }
  
  public function getStartLostModeParams()
  {
    return $this->startLostModeParams;
  }
  
  public function setStartLostModeStatus(StartLostModeStatus $startLostModeStatus)
  {
    $this->startLostModeStatus = $startLostModeStatus;
  }
  
  public function getStartLostModeStatus()
  {
    return $this->startLostModeStatus;
  }
  
  public function setStopLostModeParams(StopLostModeParams $stopLostModeParams)
  {
    $this->stopLostModeParams = $stopLostModeParams;
  }
  
  public function getStopLostModeParams()
  {
    return $this->stopLostModeParams;
  }
  
  public function setStopLostModeStatus(StopLostModeStatus $stopLostModeStatus)
  {
    $this->stopLostModeStatus = $stopLostModeStatus;
  }
  
  public function getStopLostModeStatus()
  {
    return $this->stopLostModeStatus;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
  
  public function setWipeParams(WipeParams $wipeParams)
  {
    $this->wipeParams = $wipeParams;
  }
  
  public function getWipeParams()
  {
    return $this->wipeParams;
  }
}


class_alias(Command::class, 'Google_Service_AndroidManagement_Command');

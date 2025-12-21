<?php


namespace Google\Service\AndroidManagement;

class DefaultApplicationInfo extends \Google\Collection
{
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_APPLICATION_TYPE_UNSPECIFIED = 'DEFAULT_APPLICATION_TYPE_UNSPECIFIED';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_ASSISTANT = 'DEFAULT_ASSISTANT';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_BROWSER = 'DEFAULT_BROWSER';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_CALL_REDIRECTION = 'DEFAULT_CALL_REDIRECTION';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_CALL_SCREENING = 'DEFAULT_CALL_SCREENING';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_DIALER = 'DEFAULT_DIALER';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_HOME = 'DEFAULT_HOME';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_SMS = 'DEFAULT_SMS';
  
  public const DEFAULT_APPLICATION_TYPE_DEFAULT_WALLET = 'DEFAULT_WALLET';
  protected $collection_key = 'defaultApplicationSettingAttempts';
  protected $defaultApplicationSettingAttemptsType = DefaultApplicationSettingAttempt::class;
  protected $defaultApplicationSettingAttemptsDataType = 'array';
  
  public $defaultApplicationType;
  
  public $packageName;

  
  public function setDefaultApplicationSettingAttempts($defaultApplicationSettingAttempts)
  {
    $this->defaultApplicationSettingAttempts = $defaultApplicationSettingAttempts;
  }
  
  public function getDefaultApplicationSettingAttempts()
  {
    return $this->defaultApplicationSettingAttempts;
  }
  
  public function setDefaultApplicationType($defaultApplicationType)
  {
    $this->defaultApplicationType = $defaultApplicationType;
  }
  
  public function getDefaultApplicationType()
  {
    return $this->defaultApplicationType;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(DefaultApplicationInfo::class, 'Google_Service_AndroidManagement_DefaultApplicationInfo');

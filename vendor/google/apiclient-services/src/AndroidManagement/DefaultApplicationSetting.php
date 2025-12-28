<?php


namespace Google\Service\AndroidManagement;

class DefaultApplicationSetting extends \Google\Collection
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
  protected $collection_key = 'defaultApplications';
  
  public $defaultApplicationScopes;
  
  public $defaultApplicationType;
  protected $defaultApplicationsType = DefaultApplication::class;
  protected $defaultApplicationsDataType = 'array';

  
  public function setDefaultApplicationScopes($defaultApplicationScopes)
  {
    $this->defaultApplicationScopes = $defaultApplicationScopes;
  }
  
  public function getDefaultApplicationScopes()
  {
    return $this->defaultApplicationScopes;
  }
  
  public function setDefaultApplicationType($defaultApplicationType)
  {
    $this->defaultApplicationType = $defaultApplicationType;
  }
  
  public function getDefaultApplicationType()
  {
    return $this->defaultApplicationType;
  }
  
  public function setDefaultApplications($defaultApplications)
  {
    $this->defaultApplications = $defaultApplications;
  }
  
  public function getDefaultApplications()
  {
    return $this->defaultApplications;
  }
}


class_alias(DefaultApplicationSetting::class, 'Google_Service_AndroidManagement_DefaultApplicationSetting');

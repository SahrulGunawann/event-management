<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeExecutionApiConfig extends \Google\Model
{
  
  public const ACCESS_UNKNOWN_ACCESS = 'UNKNOWN_ACCESS';
  
  public const ACCESS_MYSELF = 'MYSELF';
  
  public const ACCESS_DOMAIN = 'DOMAIN';
  
  public const ACCESS_ANYONE = 'ANYONE';
  
  public const ACCESS_ANYONE_ANONYMOUS = 'ANYONE_ANONYMOUS';
  
  public $access;

  
  public function setAccess($access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
}


class_alias(GoogleAppsScriptTypeExecutionApiConfig::class, 'Google_Service_Script_GoogleAppsScriptTypeExecutionApiConfig');

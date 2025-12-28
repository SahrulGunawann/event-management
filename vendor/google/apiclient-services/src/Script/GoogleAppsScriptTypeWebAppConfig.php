<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeWebAppConfig extends \Google\Model
{
  
  public const ACCESS_UNKNOWN_ACCESS = 'UNKNOWN_ACCESS';
  
  public const ACCESS_MYSELF = 'MYSELF';
  
  public const ACCESS_DOMAIN = 'DOMAIN';
  
  public const ACCESS_ANYONE = 'ANYONE';
  
  public const ACCESS_ANYONE_ANONYMOUS = 'ANYONE_ANONYMOUS';
  
  public const EXECUTE_AS_UNKNOWN_EXECUTE_AS = 'UNKNOWN_EXECUTE_AS';
  
  public const EXECUTE_AS_USER_ACCESSING = 'USER_ACCESSING';
  
  public const EXECUTE_AS_USER_DEPLOYING = 'USER_DEPLOYING';
  
  public $access;
  
  public $executeAs;

  
  public function setAccess($access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setExecuteAs($executeAs)
  {
    $this->executeAs = $executeAs;
  }
  
  public function getExecuteAs()
  {
    return $this->executeAs;
  }
}


class_alias(GoogleAppsScriptTypeWebAppConfig::class, 'Google_Service_Script_GoogleAppsScriptTypeWebAppConfig');

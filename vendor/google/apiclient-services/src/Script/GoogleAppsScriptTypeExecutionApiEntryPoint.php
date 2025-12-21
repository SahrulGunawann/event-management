<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeExecutionApiEntryPoint extends \Google\Model
{
  protected $entryPointConfigType = GoogleAppsScriptTypeExecutionApiConfig::class;
  protected $entryPointConfigDataType = '';

  
  public function setEntryPointConfig(GoogleAppsScriptTypeExecutionApiConfig $entryPointConfig)
  {
    $this->entryPointConfig = $entryPointConfig;
  }
  
  public function getEntryPointConfig()
  {
    return $this->entryPointConfig;
  }
}


class_alias(GoogleAppsScriptTypeExecutionApiEntryPoint::class, 'Google_Service_Script_GoogleAppsScriptTypeExecutionApiEntryPoint');

<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeWebAppEntryPoint extends \Google\Model
{
  protected $entryPointConfigType = GoogleAppsScriptTypeWebAppConfig::class;
  protected $entryPointConfigDataType = '';
  
  public $url;

  
  public function setEntryPointConfig(GoogleAppsScriptTypeWebAppConfig $entryPointConfig)
  {
    $this->entryPointConfig = $entryPointConfig;
  }
  
  public function getEntryPointConfig()
  {
    return $this->entryPointConfig;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
}


class_alias(GoogleAppsScriptTypeWebAppEntryPoint::class, 'Google_Service_Script_GoogleAppsScriptTypeWebAppEntryPoint');

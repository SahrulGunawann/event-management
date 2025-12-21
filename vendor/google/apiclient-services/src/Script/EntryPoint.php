<?php


namespace Google\Service\Script;

class EntryPoint extends \Google\Model
{
  
  public const ENTRY_POINT_TYPE_ENTRY_POINT_TYPE_UNSPECIFIED = 'ENTRY_POINT_TYPE_UNSPECIFIED';
  
  public const ENTRY_POINT_TYPE_WEB_APP = 'WEB_APP';
  
  public const ENTRY_POINT_TYPE_EXECUTION_API = 'EXECUTION_API';
  
  public const ENTRY_POINT_TYPE_ADD_ON = 'ADD_ON';
  protected $addOnType = GoogleAppsScriptTypeAddOnEntryPoint::class;
  protected $addOnDataType = '';
  
  public $entryPointType;
  protected $executionApiType = GoogleAppsScriptTypeExecutionApiEntryPoint::class;
  protected $executionApiDataType = '';
  protected $webAppType = GoogleAppsScriptTypeWebAppEntryPoint::class;
  protected $webAppDataType = '';

  
  public function setAddOn(GoogleAppsScriptTypeAddOnEntryPoint $addOn)
  {
    $this->addOn = $addOn;
  }
  
  public function getAddOn()
  {
    return $this->addOn;
  }
  
  public function setEntryPointType($entryPointType)
  {
    $this->entryPointType = $entryPointType;
  }
  
  public function getEntryPointType()
  {
    return $this->entryPointType;
  }
  
  public function setExecutionApi(GoogleAppsScriptTypeExecutionApiEntryPoint $executionApi)
  {
    $this->executionApi = $executionApi;
  }
  
  public function getExecutionApi()
  {
    return $this->executionApi;
  }
  
  public function setWebApp(GoogleAppsScriptTypeWebAppEntryPoint $webApp)
  {
    $this->webApp = $webApp;
  }
  
  public function getWebApp()
  {
    return $this->webApp;
  }
}


class_alias(EntryPoint::class, 'Google_Service_Script_EntryPoint');

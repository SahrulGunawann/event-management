<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1TelemetryAppUninstallEvent extends \Google\Model
{
  
  public const APP_TYPE_TELEMETRY_APPLICATION_TYPE_UNSPECIFIED = 'TELEMETRY_APPLICATION_TYPE_UNSPECIFIED';
  
  public const APP_TYPE_APPLICATION_TYPE_ARC = 'APPLICATION_TYPE_ARC';
  
  public const APP_TYPE_APPLICATION_TYPE_BUILT_IN = 'APPLICATION_TYPE_BUILT_IN';
  
  public const APP_TYPE_APPLICATION_TYPE_CROSTINI = 'APPLICATION_TYPE_CROSTINI';
  
  public const APP_TYPE_APPLICATION_TYPE_CHROME_APP = 'APPLICATION_TYPE_CHROME_APP';
  
  public const APP_TYPE_APPLICATION_TYPE_WEB = 'APPLICATION_TYPE_WEB';
  
  public const APP_TYPE_APPLICATION_TYPE_MAC_OS = 'APPLICATION_TYPE_MAC_OS';
  
  public const APP_TYPE_APPLICATION_TYPE_PLUGIN_VM = 'APPLICATION_TYPE_PLUGIN_VM';
  
  public const APP_TYPE_APPLICATION_TYPE_STANDALONE_BROWSER = 'APPLICATION_TYPE_STANDALONE_BROWSER';
  
  public const APP_TYPE_APPLICATION_TYPE_REMOTE = 'APPLICATION_TYPE_REMOTE';
  
  public const APP_TYPE_APPLICATION_TYPE_BOREALIS = 'APPLICATION_TYPE_BOREALIS';
  
  public const APP_TYPE_APPLICATION_TYPE_SYSTEM_WEB = 'APPLICATION_TYPE_SYSTEM_WEB';
  
  public const APP_TYPE_APPLICATION_TYPE_STANDALONE_BROWSER_CHROME_APP = 'APPLICATION_TYPE_STANDALONE_BROWSER_CHROME_APP';
  
  public const APP_TYPE_APPLICATION_TYPE_EXTENSION = 'APPLICATION_TYPE_EXTENSION';
  
  public const APP_TYPE_APPLICATION_TYPE_STANDALONE_BROWSER_EXTENSION = 'APPLICATION_TYPE_STANDALONE_BROWSER_EXTENSION';
  
  public const APP_TYPE_APPLICATION_TYPE_BRUSCHETTA = 'APPLICATION_TYPE_BRUSCHETTA';
  
  public const APP_UNINSTALL_SOURCE_APPLICATION_UNINSTALL_SOURCE_UNSPECIFIED = 'APPLICATION_UNINSTALL_SOURCE_UNSPECIFIED';
  
  public const APP_UNINSTALL_SOURCE_APPLICATION_UNINSTALL_SOURCE_APP_LIST = 'APPLICATION_UNINSTALL_SOURCE_APP_LIST';
  
  public const APP_UNINSTALL_SOURCE_APPLICATION_UNINSTALL_SOURCE_APP_MANAGEMENT = 'APPLICATION_UNINSTALL_SOURCE_APP_MANAGEMENT';
  
  public const APP_UNINSTALL_SOURCE_APPLICATION_UNINSTALL_SOURCE_SHELF = 'APPLICATION_UNINSTALL_SOURCE_SHELF';
  
  public const APP_UNINSTALL_SOURCE_APPLICATION_UNINSTALL_SOURCE_MIGRATION = 'APPLICATION_UNINSTALL_SOURCE_MIGRATION';
  
  public $appId;
  
  public $appType;
  
  public $appUninstallSource;

  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setAppUninstallSource($appUninstallSource)
  {
    $this->appUninstallSource = $appUninstallSource;
  }
  
  public function getAppUninstallSource()
  {
    return $this->appUninstallSource;
  }
}


class_alias(GoogleChromeManagementV1TelemetryAppUninstallEvent::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1TelemetryAppUninstallEvent');

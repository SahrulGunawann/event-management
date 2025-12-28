<?php


namespace Google\Service\AndroidManagement;

class StatusReportingSettings extends \Google\Model
{
  protected $applicationReportingSettingsType = ApplicationReportingSettings::class;
  protected $applicationReportingSettingsDataType = '';
  
  public $applicationReportsEnabled;
  
  public $commonCriteriaModeEnabled;
  
  public $defaultApplicationInfoReportingEnabled;
  
  public $deviceSettingsEnabled;
  
  public $displayInfoEnabled;
  
  public $hardwareStatusEnabled;
  
  public $memoryInfoEnabled;
  
  public $networkInfoEnabled;
  
  public $powerManagementEventsEnabled;
  
  public $softwareInfoEnabled;
  
  public $systemPropertiesEnabled;

  
  public function setApplicationReportingSettings(ApplicationReportingSettings $applicationReportingSettings)
  {
    $this->applicationReportingSettings = $applicationReportingSettings;
  }
  
  public function getApplicationReportingSettings()
  {
    return $this->applicationReportingSettings;
  }
  
  public function setApplicationReportsEnabled($applicationReportsEnabled)
  {
    $this->applicationReportsEnabled = $applicationReportsEnabled;
  }
  
  public function getApplicationReportsEnabled()
  {
    return $this->applicationReportsEnabled;
  }
  
  public function setCommonCriteriaModeEnabled($commonCriteriaModeEnabled)
  {
    $this->commonCriteriaModeEnabled = $commonCriteriaModeEnabled;
  }
  
  public function getCommonCriteriaModeEnabled()
  {
    return $this->commonCriteriaModeEnabled;
  }
  
  public function setDefaultApplicationInfoReportingEnabled($defaultApplicationInfoReportingEnabled)
  {
    $this->defaultApplicationInfoReportingEnabled = $defaultApplicationInfoReportingEnabled;
  }
  
  public function getDefaultApplicationInfoReportingEnabled()
  {
    return $this->defaultApplicationInfoReportingEnabled;
  }
  
  public function setDeviceSettingsEnabled($deviceSettingsEnabled)
  {
    $this->deviceSettingsEnabled = $deviceSettingsEnabled;
  }
  
  public function getDeviceSettingsEnabled()
  {
    return $this->deviceSettingsEnabled;
  }
  
  public function setDisplayInfoEnabled($displayInfoEnabled)
  {
    $this->displayInfoEnabled = $displayInfoEnabled;
  }
  
  public function getDisplayInfoEnabled()
  {
    return $this->displayInfoEnabled;
  }
  
  public function setHardwareStatusEnabled($hardwareStatusEnabled)
  {
    $this->hardwareStatusEnabled = $hardwareStatusEnabled;
  }
  
  public function getHardwareStatusEnabled()
  {
    return $this->hardwareStatusEnabled;
  }
  
  public function setMemoryInfoEnabled($memoryInfoEnabled)
  {
    $this->memoryInfoEnabled = $memoryInfoEnabled;
  }
  
  public function getMemoryInfoEnabled()
  {
    return $this->memoryInfoEnabled;
  }
  
  public function setNetworkInfoEnabled($networkInfoEnabled)
  {
    $this->networkInfoEnabled = $networkInfoEnabled;
  }
  
  public function getNetworkInfoEnabled()
  {
    return $this->networkInfoEnabled;
  }
  
  public function setPowerManagementEventsEnabled($powerManagementEventsEnabled)
  {
    $this->powerManagementEventsEnabled = $powerManagementEventsEnabled;
  }
  
  public function getPowerManagementEventsEnabled()
  {
    return $this->powerManagementEventsEnabled;
  }
  
  public function setSoftwareInfoEnabled($softwareInfoEnabled)
  {
    $this->softwareInfoEnabled = $softwareInfoEnabled;
  }
  
  public function getSoftwareInfoEnabled()
  {
    return $this->softwareInfoEnabled;
  }
  
  public function setSystemPropertiesEnabled($systemPropertiesEnabled)
  {
    $this->systemPropertiesEnabled = $systemPropertiesEnabled;
  }
  
  public function getSystemPropertiesEnabled()
  {
    return $this->systemPropertiesEnabled;
  }
}


class_alias(StatusReportingSettings::class, 'Google_Service_AndroidManagement_StatusReportingSettings');

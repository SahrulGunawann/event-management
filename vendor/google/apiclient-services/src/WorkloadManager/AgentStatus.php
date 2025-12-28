<?php


namespace Google\Service\WorkloadManager;

class AgentStatus extends \Google\Collection
{
  
  public const CLOUD_API_ACCESS_FULL_SCOPES_GRANTED_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const CLOUD_API_ACCESS_FULL_SCOPES_GRANTED_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const CLOUD_API_ACCESS_FULL_SCOPES_GRANTED_FAILURE_STATE = 'FAILURE_STATE';
  
  public const CLOUD_API_ACCESS_FULL_SCOPES_GRANTED_ERROR_STATE = 'ERROR_STATE';
  
  public const CONFIGURATION_VALID_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const CONFIGURATION_VALID_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const CONFIGURATION_VALID_FAILURE_STATE = 'FAILURE_STATE';
  
  public const CONFIGURATION_VALID_ERROR_STATE = 'ERROR_STATE';
  
  public const SYSTEMD_SERVICE_ENABLED_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const SYSTEMD_SERVICE_ENABLED_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const SYSTEMD_SERVICE_ENABLED_FAILURE_STATE = 'FAILURE_STATE';
  
  public const SYSTEMD_SERVICE_ENABLED_ERROR_STATE = 'ERROR_STATE';
  
  public const SYSTEMD_SERVICE_RUNNING_UNSPECIFIED_STATE = 'UNSPECIFIED_STATE';
  
  public const SYSTEMD_SERVICE_RUNNING_SUCCESS_STATE = 'SUCCESS_STATE';
  
  public const SYSTEMD_SERVICE_RUNNING_FAILURE_STATE = 'FAILURE_STATE';
  
  public const SYSTEMD_SERVICE_RUNNING_ERROR_STATE = 'ERROR_STATE';
  protected $collection_key = 'services';
  
  public $agentName;
  
  public $availableVersion;
  
  public $cloudApiAccessFullScopesGranted;
  
  public $configurationErrorMessage;
  
  public $configurationFilePath;
  
  public $configurationValid;
  
  public $installedVersion;
  
  public $instanceUri;
  protected $kernelVersionType = SapDiscoveryResourceInstancePropertiesKernelVersion::class;
  protected $kernelVersionDataType = '';
  protected $referencesType = AgentStatusReference::class;
  protected $referencesDataType = 'array';
  protected $servicesType = AgentStatusServiceStatus::class;
  protected $servicesDataType = 'array';
  
  public $systemdServiceEnabled;
  
  public $systemdServiceRunning;

  
  public function setAgentName($agentName)
  {
    $this->agentName = $agentName;
  }
  
  public function getAgentName()
  {
    return $this->agentName;
  }
  
  public function setAvailableVersion($availableVersion)
  {
    $this->availableVersion = $availableVersion;
  }
  
  public function getAvailableVersion()
  {
    return $this->availableVersion;
  }
  
  public function setCloudApiAccessFullScopesGranted($cloudApiAccessFullScopesGranted)
  {
    $this->cloudApiAccessFullScopesGranted = $cloudApiAccessFullScopesGranted;
  }
  
  public function getCloudApiAccessFullScopesGranted()
  {
    return $this->cloudApiAccessFullScopesGranted;
  }
  
  public function setConfigurationErrorMessage($configurationErrorMessage)
  {
    $this->configurationErrorMessage = $configurationErrorMessage;
  }
  
  public function getConfigurationErrorMessage()
  {
    return $this->configurationErrorMessage;
  }
  
  public function setConfigurationFilePath($configurationFilePath)
  {
    $this->configurationFilePath = $configurationFilePath;
  }
  
  public function getConfigurationFilePath()
  {
    return $this->configurationFilePath;
  }
  
  public function setConfigurationValid($configurationValid)
  {
    $this->configurationValid = $configurationValid;
  }
  
  public function getConfigurationValid()
  {
    return $this->configurationValid;
  }
  
  public function setInstalledVersion($installedVersion)
  {
    $this->installedVersion = $installedVersion;
  }
  
  public function getInstalledVersion()
  {
    return $this->installedVersion;
  }
  
  public function setInstanceUri($instanceUri)
  {
    $this->instanceUri = $instanceUri;
  }
  
  public function getInstanceUri()
  {
    return $this->instanceUri;
  }
  
  public function setKernelVersion(SapDiscoveryResourceInstancePropertiesKernelVersion $kernelVersion)
  {
    $this->kernelVersion = $kernelVersion;
  }
  
  public function getKernelVersion()
  {
    return $this->kernelVersion;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
  
  public function setSystemdServiceEnabled($systemdServiceEnabled)
  {
    $this->systemdServiceEnabled = $systemdServiceEnabled;
  }
  
  public function getSystemdServiceEnabled()
  {
    return $this->systemdServiceEnabled;
  }
  
  public function setSystemdServiceRunning($systemdServiceRunning)
  {
    $this->systemdServiceRunning = $systemdServiceRunning;
  }
  
  public function getSystemdServiceRunning()
  {
    return $this->systemdServiceRunning;
  }
}


class_alias(AgentStatus::class, 'Google_Service_WorkloadManager_AgentStatus');

<?php


namespace Google\Service\CloudComposer;

class SoftwareConfig extends \Google\Model
{
  
  public const WEB_SERVER_PLUGINS_MODE_WEB_SERVER_PLUGINS_MODE_UNSPECIFIED = 'WEB_SERVER_PLUGINS_MODE_UNSPECIFIED';
  
  public const WEB_SERVER_PLUGINS_MODE_PLUGINS_DISABLED = 'PLUGINS_DISABLED';
  
  public const WEB_SERVER_PLUGINS_MODE_PLUGINS_ENABLED = 'PLUGINS_ENABLED';
  
  public $airflowConfigOverrides;
  protected $cloudDataLineageIntegrationType = CloudDataLineageIntegration::class;
  protected $cloudDataLineageIntegrationDataType = '';
  
  public $envVariables;
  
  public $imageVersion;
  
  public $pypiPackages;
  
  public $pythonVersion;
  
  public $schedulerCount;
  
  public $webServerPluginsMode;

  
  public function setAirflowConfigOverrides($airflowConfigOverrides)
  {
    $this->airflowConfigOverrides = $airflowConfigOverrides;
  }
  
  public function getAirflowConfigOverrides()
  {
    return $this->airflowConfigOverrides;
  }
  
  public function setCloudDataLineageIntegration(CloudDataLineageIntegration $cloudDataLineageIntegration)
  {
    $this->cloudDataLineageIntegration = $cloudDataLineageIntegration;
  }
  
  public function getCloudDataLineageIntegration()
  {
    return $this->cloudDataLineageIntegration;
  }
  
  public function setEnvVariables($envVariables)
  {
    $this->envVariables = $envVariables;
  }
  
  public function getEnvVariables()
  {
    return $this->envVariables;
  }
  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
  
  public function setPypiPackages($pypiPackages)
  {
    $this->pypiPackages = $pypiPackages;
  }
  
  public function getPypiPackages()
  {
    return $this->pypiPackages;
  }
  
  public function setPythonVersion($pythonVersion)
  {
    $this->pythonVersion = $pythonVersion;
  }
  
  public function getPythonVersion()
  {
    return $this->pythonVersion;
  }
  
  public function setSchedulerCount($schedulerCount)
  {
    $this->schedulerCount = $schedulerCount;
  }
  
  public function getSchedulerCount()
  {
    return $this->schedulerCount;
  }
  
  public function setWebServerPluginsMode($webServerPluginsMode)
  {
    $this->webServerPluginsMode = $webServerPluginsMode;
  }
  
  public function getWebServerPluginsMode()
  {
    return $this->webServerPluginsMode;
  }
}


class_alias(SoftwareConfig::class, 'Google_Service_CloudComposer_SoftwareConfig');

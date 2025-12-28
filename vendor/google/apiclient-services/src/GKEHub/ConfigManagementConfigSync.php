<?php


namespace Google\Service\GKEHub;

class ConfigManagementConfigSync extends \Google\Collection
{
  protected $collection_key = 'deploymentOverrides';
  protected $deploymentOverridesType = ConfigManagementDeploymentOverride::class;
  protected $deploymentOverridesDataType = 'array';
  
  public $enabled;
  protected $gitType = ConfigManagementGitConfig::class;
  protected $gitDataType = '';
  
  public $metricsGcpServiceAccountEmail;
  protected $ociType = ConfigManagementOciConfig::class;
  protected $ociDataType = '';
  
  public $preventDrift;
  
  public $sourceFormat;
  
  public $stopSyncing;

  
  public function setDeploymentOverrides($deploymentOverrides)
  {
    $this->deploymentOverrides = $deploymentOverrides;
  }
  
  public function getDeploymentOverrides()
  {
    return $this->deploymentOverrides;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setGit(ConfigManagementGitConfig $git)
  {
    $this->git = $git;
  }
  
  public function getGit()
  {
    return $this->git;
  }
  
  public function setMetricsGcpServiceAccountEmail($metricsGcpServiceAccountEmail)
  {
    $this->metricsGcpServiceAccountEmail = $metricsGcpServiceAccountEmail;
  }
  
  public function getMetricsGcpServiceAccountEmail()
  {
    return $this->metricsGcpServiceAccountEmail;
  }
  
  public function setOci(ConfigManagementOciConfig $oci)
  {
    $this->oci = $oci;
  }
  
  public function getOci()
  {
    return $this->oci;
  }
  
  public function setPreventDrift($preventDrift)
  {
    $this->preventDrift = $preventDrift;
  }
  
  public function getPreventDrift()
  {
    return $this->preventDrift;
  }
  
  public function setSourceFormat($sourceFormat)
  {
    $this->sourceFormat = $sourceFormat;
  }
  
  public function getSourceFormat()
  {
    return $this->sourceFormat;
  }
  
  public function setStopSyncing($stopSyncing)
  {
    $this->stopSyncing = $stopSyncing;
  }
  
  public function getStopSyncing()
  {
    return $this->stopSyncing;
  }
}


class_alias(ConfigManagementConfigSync::class, 'Google_Service_GKEHub_ConfigManagementConfigSync');

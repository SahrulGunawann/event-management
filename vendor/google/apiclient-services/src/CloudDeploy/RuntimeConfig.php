<?php


namespace Google\Service\CloudDeploy;

class RuntimeConfig extends \Google\Model
{
  protected $cloudRunType = CloudRunConfig::class;
  protected $cloudRunDataType = '';
  protected $kubernetesType = KubernetesConfig::class;
  protected $kubernetesDataType = '';

  
  public function setCloudRun(CloudRunConfig $cloudRun)
  {
    $this->cloudRun = $cloudRun;
  }
  
  public function getCloudRun()
  {
    return $this->cloudRun;
  }
  
  public function setKubernetes(KubernetesConfig $kubernetes)
  {
    $this->kubernetes = $kubernetes;
  }
  
  public function getKubernetes()
  {
    return $this->kubernetes;
  }
}


class_alias(RuntimeConfig::class, 'Google_Service_CloudDeploy_RuntimeConfig');

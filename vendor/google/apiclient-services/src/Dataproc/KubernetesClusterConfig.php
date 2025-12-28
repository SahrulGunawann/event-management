<?php


namespace Google\Service\Dataproc;

class KubernetesClusterConfig extends \Google\Model
{
  protected $gkeClusterConfigType = GkeClusterConfig::class;
  protected $gkeClusterConfigDataType = '';
  
  public $kubernetesNamespace;
  protected $kubernetesSoftwareConfigType = KubernetesSoftwareConfig::class;
  protected $kubernetesSoftwareConfigDataType = '';

  
  public function setGkeClusterConfig(GkeClusterConfig $gkeClusterConfig)
  {
    $this->gkeClusterConfig = $gkeClusterConfig;
  }
  
  public function getGkeClusterConfig()
  {
    return $this->gkeClusterConfig;
  }
  
  public function setKubernetesNamespace($kubernetesNamespace)
  {
    $this->kubernetesNamespace = $kubernetesNamespace;
  }
  
  public function getKubernetesNamespace()
  {
    return $this->kubernetesNamespace;
  }
  
  public function setKubernetesSoftwareConfig(KubernetesSoftwareConfig $kubernetesSoftwareConfig)
  {
    $this->kubernetesSoftwareConfig = $kubernetesSoftwareConfig;
  }
  
  public function getKubernetesSoftwareConfig()
  {
    return $this->kubernetesSoftwareConfig;
  }
}


class_alias(KubernetesClusterConfig::class, 'Google_Service_Dataproc_KubernetesClusterConfig');

<?php


namespace Google\Service\Dataproc;

class VirtualClusterConfig extends \Google\Model
{
  protected $auxiliaryServicesConfigType = AuxiliaryServicesConfig::class;
  protected $auxiliaryServicesConfigDataType = '';
  protected $kubernetesClusterConfigType = KubernetesClusterConfig::class;
  protected $kubernetesClusterConfigDataType = '';
  
  public $stagingBucket;

  
  public function setAuxiliaryServicesConfig(AuxiliaryServicesConfig $auxiliaryServicesConfig)
  {
    $this->auxiliaryServicesConfig = $auxiliaryServicesConfig;
  }
  
  public function getAuxiliaryServicesConfig()
  {
    return $this->auxiliaryServicesConfig;
  }
  
  public function setKubernetesClusterConfig(KubernetesClusterConfig $kubernetesClusterConfig)
  {
    $this->kubernetesClusterConfig = $kubernetesClusterConfig;
  }
  
  public function getKubernetesClusterConfig()
  {
    return $this->kubernetesClusterConfig;
  }
  
  public function setStagingBucket($stagingBucket)
  {
    $this->stagingBucket = $stagingBucket;
  }
  
  public function getStagingBucket()
  {
    return $this->stagingBucket;
  }
}


class_alias(VirtualClusterConfig::class, 'Google_Service_Dataproc_VirtualClusterConfig');

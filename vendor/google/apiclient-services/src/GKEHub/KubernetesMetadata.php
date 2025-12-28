<?php


namespace Google\Service\GKEHub;

class KubernetesMetadata extends \Google\Model
{
  
  public $kubernetesApiServerVersion;
  
  public $memoryMb;
  
  public $nodeCount;
  
  public $nodeProviderId;
  
  public $updateTime;
  
  public $vcpuCount;

  
  public function setKubernetesApiServerVersion($kubernetesApiServerVersion)
  {
    $this->kubernetesApiServerVersion = $kubernetesApiServerVersion;
  }
  
  public function getKubernetesApiServerVersion()
  {
    return $this->kubernetesApiServerVersion;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setNodeCount($nodeCount)
  {
    $this->nodeCount = $nodeCount;
  }
  
  public function getNodeCount()
  {
    return $this->nodeCount;
  }
  
  public function setNodeProviderId($nodeProviderId)
  {
    $this->nodeProviderId = $nodeProviderId;
  }
  
  public function getNodeProviderId()
  {
    return $this->nodeProviderId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVcpuCount($vcpuCount)
  {
    $this->vcpuCount = $vcpuCount;
  }
  
  public function getVcpuCount()
  {
    return $this->vcpuCount;
  }
}


class_alias(KubernetesMetadata::class, 'Google_Service_GKEHub_KubernetesMetadata');

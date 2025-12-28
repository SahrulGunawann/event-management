<?php


namespace Google\Service\GKEOnPrem;

class BareMetalWorkloadNodeConfig extends \Google\Model
{
  
  public const CONTAINER_RUNTIME_CONTAINER_RUNTIME_UNSPECIFIED = 'CONTAINER_RUNTIME_UNSPECIFIED';
  
  public const CONTAINER_RUNTIME_CONTAINERD = 'CONTAINERD';
  
  public $containerRuntime;
  
  public $maxPodsPerNode;

  
  public function setContainerRuntime($containerRuntime)
  {
    $this->containerRuntime = $containerRuntime;
  }
  
  public function getContainerRuntime()
  {
    return $this->containerRuntime;
  }
  
  public function setMaxPodsPerNode($maxPodsPerNode)
  {
    $this->maxPodsPerNode = $maxPodsPerNode;
  }
  
  public function getMaxPodsPerNode()
  {
    return $this->maxPodsPerNode;
  }
}


class_alias(BareMetalWorkloadNodeConfig::class, 'Google_Service_GKEOnPrem_BareMetalWorkloadNodeConfig');

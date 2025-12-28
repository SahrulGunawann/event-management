<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminControlPlaneNodeConfig extends \Google\Model
{
  
  public $cpus;
  
  public $memory;
  
  public $replicas;

  
  public function setCpus($cpus)
  {
    $this->cpus = $cpus;
  }
  
  public function getCpus()
  {
    return $this->cpus;
  }
  
  public function setMemory($memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
}


class_alias(VmwareAdminControlPlaneNodeConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminControlPlaneNodeConfig');

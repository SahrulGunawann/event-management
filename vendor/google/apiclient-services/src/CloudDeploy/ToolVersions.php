<?php


namespace Google\Service\CloudDeploy;

class ToolVersions extends \Google\Model
{
  
  public $docker;
  
  public $helm;
  
  public $kpt;
  
  public $kubectl;
  
  public $kustomize;
  
  public $skaffold;

  
  public function setDocker($docker)
  {
    $this->docker = $docker;
  }
  
  public function getDocker()
  {
    return $this->docker;
  }
  
  public function setHelm($helm)
  {
    $this->helm = $helm;
  }
  
  public function getHelm()
  {
    return $this->helm;
  }
  
  public function setKpt($kpt)
  {
    $this->kpt = $kpt;
  }
  
  public function getKpt()
  {
    return $this->kpt;
  }
  
  public function setKubectl($kubectl)
  {
    $this->kubectl = $kubectl;
  }
  
  public function getKubectl()
  {
    return $this->kubectl;
  }
  
  public function setKustomize($kustomize)
  {
    $this->kustomize = $kustomize;
  }
  
  public function getKustomize()
  {
    return $this->kustomize;
  }
  
  public function setSkaffold($skaffold)
  {
    $this->skaffold = $skaffold;
  }
  
  public function getSkaffold()
  {
    return $this->skaffold;
  }
}


class_alias(ToolVersions::class, 'Google_Service_CloudDeploy_ToolVersions');

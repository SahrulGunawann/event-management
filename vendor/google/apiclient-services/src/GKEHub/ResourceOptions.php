<?php


namespace Google\Service\GKEHub;

class ResourceOptions extends \Google\Model
{
  
  public $connectVersion;
  
  public $k8sVersion;
  
  public $v1beta1Crd;

  
  public function setConnectVersion($connectVersion)
  {
    $this->connectVersion = $connectVersion;
  }
  
  public function getConnectVersion()
  {
    return $this->connectVersion;
  }
  
  public function setK8sVersion($k8sVersion)
  {
    $this->k8sVersion = $k8sVersion;
  }
  
  public function getK8sVersion()
  {
    return $this->k8sVersion;
  }
  
  public function setV1beta1Crd($v1beta1Crd)
  {
    $this->v1beta1Crd = $v1beta1Crd;
  }
  
  public function getV1beta1Crd()
  {
    return $this->v1beta1Crd;
  }
}


class_alias(ResourceOptions::class, 'Google_Service_GKEHub_ResourceOptions');

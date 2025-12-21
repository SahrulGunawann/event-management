<?php


namespace Google\Service\CloudDeploy;

class ServiceNetworking extends \Google\Model
{
  
  public $deployment;
  
  public $disablePodOverprovisioning;
  
  public $podSelectorLabel;
  
  public $service;

  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setDisablePodOverprovisioning($disablePodOverprovisioning)
  {
    $this->disablePodOverprovisioning = $disablePodOverprovisioning;
  }
  
  public function getDisablePodOverprovisioning()
  {
    return $this->disablePodOverprovisioning;
  }
  
  public function setPodSelectorLabel($podSelectorLabel)
  {
    $this->podSelectorLabel = $podSelectorLabel;
  }
  
  public function getPodSelectorLabel()
  {
    return $this->podSelectorLabel;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(ServiceNetworking::class, 'Google_Service_CloudDeploy_ServiceNetworking');

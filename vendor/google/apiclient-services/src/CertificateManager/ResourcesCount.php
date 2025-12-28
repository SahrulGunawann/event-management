<?php


namespace Google\Service\CertificateManager;

class ResourcesCount extends \Google\Model
{
  
  public $certificates;
  
  public $computeTime;
  
  public $name;

  
  public function setCertificates($certificates)
  {
    $this->certificates = $certificates;
  }
  
  public function getCertificates()
  {
    return $this->certificates;
  }
  
  public function setComputeTime($computeTime)
  {
    $this->computeTime = $computeTime;
  }
  
  public function getComputeTime()
  {
    return $this->computeTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ResourcesCount::class, 'Google_Service_CertificateManager_ResourcesCount');

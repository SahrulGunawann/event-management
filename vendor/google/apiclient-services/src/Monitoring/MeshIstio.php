<?php


namespace Google\Service\Monitoring;

class MeshIstio extends \Google\Model
{
  
  public $meshUid;
  
  public $serviceName;
  
  public $serviceNamespace;

  
  public function setMeshUid($meshUid)
  {
    $this->meshUid = $meshUid;
  }
  
  public function getMeshUid()
  {
    return $this->meshUid;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setServiceNamespace($serviceNamespace)
  {
    $this->serviceNamespace = $serviceNamespace;
  }
  
  public function getServiceNamespace()
  {
    return $this->serviceNamespace;
  }
}


class_alias(MeshIstio::class, 'Google_Service_Monitoring_MeshIstio');

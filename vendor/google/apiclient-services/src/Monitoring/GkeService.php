<?php


namespace Google\Service\Monitoring;

class GkeService extends \Google\Model
{
  
  public $clusterName;
  
  public $location;
  
  public $namespaceName;
  
  public $projectId;
  
  public $serviceName;

  
  public function setClusterName($clusterName)
  {
    $this->clusterName = $clusterName;
  }
  
  public function getClusterName()
  {
    return $this->clusterName;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNamespaceName($namespaceName)
  {
    $this->namespaceName = $namespaceName;
  }
  
  public function getNamespaceName()
  {
    return $this->namespaceName;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
}


class_alias(GkeService::class, 'Google_Service_Monitoring_GkeService');

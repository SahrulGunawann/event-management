<?php


namespace Google\Service\Monitoring;

class GkeNamespace extends \Google\Model
{
  
  public $clusterName;
  
  public $location;
  
  public $namespaceName;
  
  public $projectId;

  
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
}


class_alias(GkeNamespace::class, 'Google_Service_Monitoring_GkeNamespace');

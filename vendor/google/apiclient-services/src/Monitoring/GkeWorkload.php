<?php


namespace Google\Service\Monitoring;

class GkeWorkload extends \Google\Model
{
  
  public $clusterName;
  
  public $location;
  
  public $namespaceName;
  
  public $projectId;
  
  public $topLevelControllerName;
  
  public $topLevelControllerType;

  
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
  
  public function setTopLevelControllerName($topLevelControllerName)
  {
    $this->topLevelControllerName = $topLevelControllerName;
  }
  
  public function getTopLevelControllerName()
  {
    return $this->topLevelControllerName;
  }
  
  public function setTopLevelControllerType($topLevelControllerType)
  {
    $this->topLevelControllerType = $topLevelControllerType;
  }
  
  public function getTopLevelControllerType()
  {
    return $this->topLevelControllerType;
  }
}


class_alias(GkeWorkload::class, 'Google_Service_Monitoring_GkeWorkload');

<?php


namespace Google\Service\Dataproc;

class ManagedGroupConfig extends \Google\Model
{
  
  public $instanceGroupManagerName;
  
  public $instanceGroupManagerUri;
  
  public $instanceTemplateName;

  
  public function setInstanceGroupManagerName($instanceGroupManagerName)
  {
    $this->instanceGroupManagerName = $instanceGroupManagerName;
  }
  
  public function getInstanceGroupManagerName()
  {
    return $this->instanceGroupManagerName;
  }
  
  public function setInstanceGroupManagerUri($instanceGroupManagerUri)
  {
    $this->instanceGroupManagerUri = $instanceGroupManagerUri;
  }
  
  public function getInstanceGroupManagerUri()
  {
    return $this->instanceGroupManagerUri;
  }
  
  public function setInstanceTemplateName($instanceTemplateName)
  {
    $this->instanceTemplateName = $instanceTemplateName;
  }
  
  public function getInstanceTemplateName()
  {
    return $this->instanceTemplateName;
  }
}


class_alias(ManagedGroupConfig::class, 'Google_Service_Dataproc_ManagedGroupConfig');

<?php


namespace Google\Service\Dataproc;

class NodeGroup extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $labels;
  
  public $name;
  protected $nodeGroupConfigType = InstanceGroupConfig::class;
  protected $nodeGroupConfigDataType = '';
  
  public $roles;

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeGroupConfig(InstanceGroupConfig $nodeGroupConfig)
  {
    $this->nodeGroupConfig = $nodeGroupConfig;
  }
  
  public function getNodeGroupConfig()
  {
    return $this->nodeGroupConfig;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(NodeGroup::class, 'Google_Service_Dataproc_NodeGroup');

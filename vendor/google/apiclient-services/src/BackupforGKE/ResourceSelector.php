<?php


namespace Google\Service\BackupforGKE;

class ResourceSelector extends \Google\Model
{
  protected $groupKindType = GroupKind::class;
  protected $groupKindDataType = '';
  
  public $labels;
  
  public $name;
  
  public $namespace;

  
  public function setGroupKind(GroupKind $groupKind)
  {
    $this->groupKind = $groupKind;
  }
  
  public function getGroupKind()
  {
    return $this->groupKind;
  }
  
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
  
  public function setNamespace($namespace)
  {
    $this->namespace = $namespace;
  }
  
  public function getNamespace()
  {
    return $this->namespace;
  }
}


class_alias(ResourceSelector::class, 'Google_Service_BackupforGKE_ResourceSelector');

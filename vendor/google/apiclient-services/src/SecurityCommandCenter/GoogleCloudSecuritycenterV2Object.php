<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Object extends \Google\Collection
{
  protected $collection_key = 'containers';
  protected $containersType = GoogleCloudSecuritycenterV2Container::class;
  protected $containersDataType = 'array';
  
  public $group;
  
  public $kind;
  
  public $name;
  
  public $ns;

  
  public function setContainers($containers)
  {
    $this->containers = $containers;
  }
  
  public function getContainers()
  {
    return $this->containers;
  }
  
  public function setGroup($group)
  {
    $this->group = $group;
  }
  
  public function getGroup()
  {
    return $this->group;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNs($ns)
  {
    $this->ns = $ns;
  }
  
  public function getNs()
  {
    return $this->ns;
  }
}


class_alias(GoogleCloudSecuritycenterV2Object::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Object');

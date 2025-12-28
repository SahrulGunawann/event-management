<?php


namespace Google\Service\NetworkServices;

class HttpRoute extends \Google\Collection
{
  protected $collection_key = 'rules';
  
  public $createTime;
  
  public $description;
  
  public $gateways;
  
  public $hostnames;
  
  public $labels;
  
  public $meshes;
  
  public $name;
  protected $rulesType = HttpRouteRouteRule::class;
  protected $rulesDataType = 'array';
  
  public $selfLink;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setGateways($gateways)
  {
    $this->gateways = $gateways;
  }
  
  public function getGateways()
  {
    return $this->gateways;
  }
  
  public function setHostnames($hostnames)
  {
    $this->hostnames = $hostnames;
  }
  
  public function getHostnames()
  {
    return $this->hostnames;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMeshes($meshes)
  {
    $this->meshes = $meshes;
  }
  
  public function getMeshes()
  {
    return $this->meshes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRules($rules)
  {
    $this->rules = $rules;
  }
  
  public function getRules()
  {
    return $this->rules;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(HttpRoute::class, 'Google_Service_NetworkServices_HttpRoute');

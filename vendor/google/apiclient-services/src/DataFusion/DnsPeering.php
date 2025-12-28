<?php


namespace Google\Service\DataFusion;

class DnsPeering extends \Google\Model
{
  
  public $description;
  
  public $domain;
  
  public $name;
  
  public $targetNetwork;
  
  public $targetProject;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetNetwork($targetNetwork)
  {
    $this->targetNetwork = $targetNetwork;
  }
  
  public function getTargetNetwork()
  {
    return $this->targetNetwork;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
}


class_alias(DnsPeering::class, 'Google_Service_DataFusion_DnsPeering');

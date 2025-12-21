<?php


namespace Google\Service\SQLAdmin;

class InstanceReference extends \Google\Model
{
  
  public $name;
  
  public $project;
  
  public $region;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProject($project)
  {
    $this->project = $project;
  }
  
  public function getProject()
  {
    return $this->project;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(InstanceReference::class, 'Google_Service_SQLAdmin_InstanceReference');

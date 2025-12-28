<?php


namespace Google\Service\ServerlessVPCAccess;

class Subnet extends \Google\Model
{
  
  public $name;
  
  public $projectId;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(Subnet::class, 'Google_Service_ServerlessVPCAccess_Subnet');

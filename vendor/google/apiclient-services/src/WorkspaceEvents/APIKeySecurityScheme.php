<?php


namespace Google\Service\WorkspaceEvents;

class APIKeySecurityScheme extends \Google\Model
{
  
  public $description;
  
  public $location;
  
  public $name;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(APIKeySecurityScheme::class, 'Google_Service_WorkspaceEvents_APIKeySecurityScheme');

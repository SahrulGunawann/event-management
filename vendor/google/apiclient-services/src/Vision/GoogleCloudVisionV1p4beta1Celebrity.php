<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p4beta1Celebrity extends \Google\Model
{
  
  public $description;
  
  public $displayName;
  
  public $name;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(GoogleCloudVisionV1p4beta1Celebrity::class, 'Google_Service_Vision_GoogleCloudVisionV1p4beta1Celebrity');

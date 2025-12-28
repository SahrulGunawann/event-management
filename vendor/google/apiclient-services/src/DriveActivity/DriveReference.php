<?php


namespace Google\Service\DriveActivity;

class DriveReference extends \Google\Model
{
  
  public $name;
  
  public $title;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(DriveReference::class, 'Google_Service_DriveActivity_DriveReference');

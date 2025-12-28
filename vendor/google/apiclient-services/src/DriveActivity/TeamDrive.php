<?php


namespace Google\Service\DriveActivity;

class TeamDrive extends \Google\Model
{
  
  public $name;
  protected $rootType = DriveItem::class;
  protected $rootDataType = '';
  
  public $title;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRoot(DriveItem $root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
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


class_alias(TeamDrive::class, 'Google_Service_DriveActivity_TeamDrive');

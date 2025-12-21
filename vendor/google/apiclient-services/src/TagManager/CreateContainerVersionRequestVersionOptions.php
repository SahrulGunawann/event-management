<?php


namespace Google\Service\TagManager;

class CreateContainerVersionRequestVersionOptions extends \Google\Model
{
  
  public $name;
  
  public $notes;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNotes($notes)
  {
    $this->notes = $notes;
  }
  
  public function getNotes()
  {
    return $this->notes;
  }
}


class_alias(CreateContainerVersionRequestVersionOptions::class, 'Google_Service_TagManager_CreateContainerVersionRequestVersionOptions');

<?php


namespace Google\Service\CloudSearch;

class RenameEvent extends \Google\Model
{
  
  public $newName;
  
  public $originalName;

  
  public function setNewName($newName)
  {
    $this->newName = $newName;
  }
  
  public function getNewName()
  {
    return $this->newName;
  }
  
  public function setOriginalName($originalName)
  {
    $this->originalName = $originalName;
  }
  
  public function getOriginalName()
  {
    return $this->originalName;
  }
}


class_alias(RenameEvent::class, 'Google_Service_CloudSearch_RenameEvent');

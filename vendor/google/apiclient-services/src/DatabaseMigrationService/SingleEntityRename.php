<?php


namespace Google\Service\DatabaseMigrationService;

class SingleEntityRename extends \Google\Model
{
  
  public $newName;

  
  public function setNewName($newName)
  {
    $this->newName = $newName;
  }
  
  public function getNewName()
  {
    return $this->newName;
  }
}


class_alias(SingleEntityRename::class, 'Google_Service_DatabaseMigrationService_SingleEntityRename');

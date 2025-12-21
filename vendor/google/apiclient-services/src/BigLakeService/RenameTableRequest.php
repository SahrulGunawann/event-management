<?php


namespace Google\Service\BigLakeService;

class RenameTableRequest extends \Google\Model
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


class_alias(RenameTableRequest::class, 'Google_Service_BigLakeService_RenameTableRequest');

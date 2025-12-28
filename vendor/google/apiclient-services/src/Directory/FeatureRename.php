<?php


namespace Google\Service\Directory;

class FeatureRename extends \Google\Model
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


class_alias(FeatureRename::class, 'Google_Service_Directory_FeatureRename');

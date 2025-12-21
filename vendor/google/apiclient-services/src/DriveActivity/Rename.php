<?php


namespace Google\Service\DriveActivity;

class Rename extends \Google\Model
{
  
  public $newTitle;
  
  public $oldTitle;

  
  public function setNewTitle($newTitle)
  {
    $this->newTitle = $newTitle;
  }
  
  public function getNewTitle()
  {
    return $this->newTitle;
  }
  
  public function setOldTitle($oldTitle)
  {
    $this->oldTitle = $oldTitle;
  }
  
  public function getOldTitle()
  {
    return $this->oldTitle;
  }
}


class_alias(Rename::class, 'Google_Service_DriveActivity_Rename');

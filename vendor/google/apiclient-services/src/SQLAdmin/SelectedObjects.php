<?php


namespace Google\Service\SQLAdmin;

class SelectedObjects extends \Google\Model
{
  
  public $database;

  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
}


class_alias(SelectedObjects::class, 'Google_Service_SQLAdmin_SelectedObjects');

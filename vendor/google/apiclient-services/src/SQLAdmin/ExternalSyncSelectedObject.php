<?php


namespace Google\Service\SQLAdmin;

class ExternalSyncSelectedObject extends \Google\Model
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


class_alias(ExternalSyncSelectedObject::class, 'Google_Service_SQLAdmin_ExternalSyncSelectedObject');

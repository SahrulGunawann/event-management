<?php


namespace Google\Service\Spanner;

class CreateDatabaseMetadata extends \Google\Model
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


class_alias(CreateDatabaseMetadata::class, 'Google_Service_Spanner_CreateDatabaseMetadata');

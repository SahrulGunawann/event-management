<?php


namespace Google\Service\Spanner;

class UpdateDatabaseRequest extends \Google\Model
{
  protected $databaseType = Database::class;
  protected $databaseDataType = '';
  
  public $updateMask;

  
  public function setDatabase(Database $database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateDatabaseRequest::class, 'Google_Service_Spanner_UpdateDatabaseRequest');

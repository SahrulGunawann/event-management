<?php


namespace Google\Service\OracleDatabase;

class ListAutonomousDatabaseBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'autonomousDatabaseBackups';
  protected $autonomousDatabaseBackupsType = AutonomousDatabaseBackup::class;
  protected $autonomousDatabaseBackupsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAutonomousDatabaseBackups($autonomousDatabaseBackups)
  {
    $this->autonomousDatabaseBackups = $autonomousDatabaseBackups;
  }
  
  public function getAutonomousDatabaseBackups()
  {
    return $this->autonomousDatabaseBackups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListAutonomousDatabaseBackupsResponse::class, 'Google_Service_OracleDatabase_ListAutonomousDatabaseBackupsResponse');

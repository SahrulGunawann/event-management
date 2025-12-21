<?php


namespace Google\Service\SQLAdmin;

class ListBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $backupsType = Backup::class;
  protected $backupsDataType = 'array';
  
  public $nextPageToken;
  protected $warningsType = ApiWarning::class;
  protected $warningsDataType = 'array';

  
  public function setBackups($backups)
  {
    $this->backups = $backups;
  }
  
  public function getBackups()
  {
    return $this->backups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(ListBackupsResponse::class, 'Google_Service_SQLAdmin_ListBackupsResponse');

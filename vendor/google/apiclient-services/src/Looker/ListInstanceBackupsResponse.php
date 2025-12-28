<?php


namespace Google\Service\Looker;

class ListInstanceBackupsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $instanceBackupsType = InstanceBackup::class;
  protected $instanceBackupsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setInstanceBackups($instanceBackups)
  {
    $this->instanceBackups = $instanceBackups;
  }
  
  public function getInstanceBackups()
  {
    return $this->instanceBackups;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListInstanceBackupsResponse::class, 'Google_Service_Looker_ListInstanceBackupsResponse');

<?php


namespace Google\Service\Backupdr;

class ListResourceBackupConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'resourceBackupConfigs';
  
  public $nextPageToken;
  protected $resourceBackupConfigsType = ResourceBackupConfig::class;
  protected $resourceBackupConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResourceBackupConfigs($resourceBackupConfigs)
  {
    $this->resourceBackupConfigs = $resourceBackupConfigs;
  }
  
  public function getResourceBackupConfigs()
  {
    return $this->resourceBackupConfigs;
  }
}


class_alias(ListResourceBackupConfigsResponse::class, 'Google_Service_Backupdr_ListResourceBackupConfigsResponse');

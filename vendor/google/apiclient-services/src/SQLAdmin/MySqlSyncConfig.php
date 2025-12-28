<?php


namespace Google\Service\SQLAdmin;

class MySqlSyncConfig extends \Google\Collection
{
  protected $collection_key = 'initialSyncFlags';
  protected $initialSyncFlagsType = SyncFlags::class;
  protected $initialSyncFlagsDataType = 'array';

  
  public function setInitialSyncFlags($initialSyncFlags)
  {
    $this->initialSyncFlags = $initialSyncFlags;
  }
  
  public function getInitialSyncFlags()
  {
    return $this->initialSyncFlags;
  }
}


class_alias(MySqlSyncConfig::class, 'Google_Service_SQLAdmin_MySqlSyncConfig');

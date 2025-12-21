<?php


namespace Google\Service\CloudRedis;

class AOFConfig extends \Google\Model
{
  
  public const APPEND_FSYNC_APPEND_FSYNC_UNSPECIFIED = 'APPEND_FSYNC_UNSPECIFIED';
  
  public const APPEND_FSYNC_NO = 'NO';
  
  public const APPEND_FSYNC_EVERYSEC = 'EVERYSEC';
  
  public const APPEND_FSYNC_ALWAYS = 'ALWAYS';
  
  public $appendFsync;

  
  public function setAppendFsync($appendFsync)
  {
    $this->appendFsync = $appendFsync;
  }
  
  public function getAppendFsync()
  {
    return $this->appendFsync;
  }
}


class_alias(AOFConfig::class, 'Google_Service_CloudRedis_AOFConfig');

<?php


namespace Google\Service\BigtableAdmin;

class TieredStorageConfig extends \Google\Model
{
  protected $infrequentAccessType = TieredStorageRule::class;
  protected $infrequentAccessDataType = '';

  
  public function setInfrequentAccess(TieredStorageRule $infrequentAccess)
  {
    $this->infrequentAccess = $infrequentAccess;
  }
  
  public function getInfrequentAccess()
  {
    return $this->infrequentAccess;
  }
}


class_alias(TieredStorageConfig::class, 'Google_Service_BigtableAdmin_TieredStorageConfig');

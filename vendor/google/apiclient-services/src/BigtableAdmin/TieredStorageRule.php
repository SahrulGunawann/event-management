<?php


namespace Google\Service\BigtableAdmin;

class TieredStorageRule extends \Google\Model
{
  
  public $includeIfOlderThan;

  
  public function setIncludeIfOlderThan($includeIfOlderThan)
  {
    $this->includeIfOlderThan = $includeIfOlderThan;
  }
  
  public function getIncludeIfOlderThan()
  {
    return $this->includeIfOlderThan;
  }
}


class_alias(TieredStorageRule::class, 'Google_Service_BigtableAdmin_TieredStorageRule');

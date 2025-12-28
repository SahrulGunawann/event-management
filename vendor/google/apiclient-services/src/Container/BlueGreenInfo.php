<?php


namespace Google\Service\Container;

class BlueGreenInfo extends \Google\Collection
{
  
  public const PHASE_PHASE_UNSPECIFIED = 'PHASE_UNSPECIFIED';
  
  public const PHASE_UPDATE_STARTED = 'UPDATE_STARTED';
  
  public const PHASE_CREATING_GREEN_POOL = 'CREATING_GREEN_POOL';
  
  public const PHASE_CORDONING_BLUE_POOL = 'CORDONING_BLUE_POOL';
  
  public const PHASE_DRAINING_BLUE_POOL = 'DRAINING_BLUE_POOL';
  
  public const PHASE_NODE_POOL_SOAKING = 'NODE_POOL_SOAKING';
  
  public const PHASE_DELETING_BLUE_POOL = 'DELETING_BLUE_POOL';
  
  public const PHASE_ROLLBACK_STARTED = 'ROLLBACK_STARTED';
  protected $collection_key = 'greenInstanceGroupUrls';
  
  public $blueInstanceGroupUrls;
  
  public $bluePoolDeletionStartTime;
  
  public $greenInstanceGroupUrls;
  
  public $greenPoolVersion;
  
  public $phase;

  
  public function setBlueInstanceGroupUrls($blueInstanceGroupUrls)
  {
    $this->blueInstanceGroupUrls = $blueInstanceGroupUrls;
  }
  
  public function getBlueInstanceGroupUrls()
  {
    return $this->blueInstanceGroupUrls;
  }
  
  public function setBluePoolDeletionStartTime($bluePoolDeletionStartTime)
  {
    $this->bluePoolDeletionStartTime = $bluePoolDeletionStartTime;
  }
  
  public function getBluePoolDeletionStartTime()
  {
    return $this->bluePoolDeletionStartTime;
  }
  
  public function setGreenInstanceGroupUrls($greenInstanceGroupUrls)
  {
    $this->greenInstanceGroupUrls = $greenInstanceGroupUrls;
  }
  
  public function getGreenInstanceGroupUrls()
  {
    return $this->greenInstanceGroupUrls;
  }
  
  public function setGreenPoolVersion($greenPoolVersion)
  {
    $this->greenPoolVersion = $greenPoolVersion;
  }
  
  public function getGreenPoolVersion()
  {
    return $this->greenPoolVersion;
  }
  
  public function setPhase($phase)
  {
    $this->phase = $phase;
  }
  
  public function getPhase()
  {
    return $this->phase;
  }
}


class_alias(BlueGreenInfo::class, 'Google_Service_Container_BlueGreenInfo');

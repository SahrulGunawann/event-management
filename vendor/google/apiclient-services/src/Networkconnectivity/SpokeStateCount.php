<?php


namespace Google\Service\Networkconnectivity;

class SpokeStateCount extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ACCEPTING = 'ACCEPTING';
  
  public const STATE_REJECTING = 'REJECTING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_OBSOLETE = 'OBSOLETE';
  
  public const STATE_FAILED = 'FAILED';
  
  public $count;
  
  public $state;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(SpokeStateCount::class, 'Google_Service_Networkconnectivity_SpokeStateCount');

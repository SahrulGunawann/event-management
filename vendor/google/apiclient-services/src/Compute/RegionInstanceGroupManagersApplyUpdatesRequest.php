<?php


namespace Google\Service\Compute;

class RegionInstanceGroupManagersApplyUpdatesRequest extends \Google\Collection
{
  
  public const MINIMAL_ACTION_NONE = 'NONE';
  
  public const MINIMAL_ACTION_REFRESH = 'REFRESH';
  
  public const MINIMAL_ACTION_REPLACE = 'REPLACE';
  
  public const MINIMAL_ACTION_RESTART = 'RESTART';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_NONE = 'NONE';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_REFRESH = 'REFRESH';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_REPLACE = 'REPLACE';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_RESTART = 'RESTART';
  protected $collection_key = 'instances';
  
  public $allInstances;
  
  public $instances;
  
  public $minimalAction;
  
  public $mostDisruptiveAllowedAction;

  
  public function setAllInstances($allInstances)
  {
    $this->allInstances = $allInstances;
  }
  
  public function getAllInstances()
  {
    return $this->allInstances;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setMinimalAction($minimalAction)
  {
    $this->minimalAction = $minimalAction;
  }
  
  public function getMinimalAction()
  {
    return $this->minimalAction;
  }
  
  public function setMostDisruptiveAllowedAction($mostDisruptiveAllowedAction)
  {
    $this->mostDisruptiveAllowedAction = $mostDisruptiveAllowedAction;
  }
  
  public function getMostDisruptiveAllowedAction()
  {
    return $this->mostDisruptiveAllowedAction;
  }
}


class_alias(RegionInstanceGroupManagersApplyUpdatesRequest::class, 'Google_Service_Compute_RegionInstanceGroupManagersApplyUpdatesRequest');

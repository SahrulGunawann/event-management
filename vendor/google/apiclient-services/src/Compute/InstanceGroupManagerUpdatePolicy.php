<?php


namespace Google\Service\Compute;

class InstanceGroupManagerUpdatePolicy extends \Google\Model
{
  
  public const INSTANCE_REDISTRIBUTION_TYPE_NONE = 'NONE';
  
  public const INSTANCE_REDISTRIBUTION_TYPE_PROACTIVE = 'PROACTIVE';
  
  public const MINIMAL_ACTION_NONE = 'NONE';
  
  public const MINIMAL_ACTION_REFRESH = 'REFRESH';
  
  public const MINIMAL_ACTION_REPLACE = 'REPLACE';
  
  public const MINIMAL_ACTION_RESTART = 'RESTART';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_NONE = 'NONE';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_REFRESH = 'REFRESH';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_REPLACE = 'REPLACE';
  
  public const MOST_DISRUPTIVE_ALLOWED_ACTION_RESTART = 'RESTART';
  
  public const REPLACEMENT_METHOD_RECREATE = 'RECREATE';
  
  public const REPLACEMENT_METHOD_SUBSTITUTE = 'SUBSTITUTE';
  
  public const TYPE_OPPORTUNISTIC = 'OPPORTUNISTIC';
  
  public const TYPE_PROACTIVE = 'PROACTIVE';
  
  public $instanceRedistributionType;
  protected $maxSurgeType = FixedOrPercent::class;
  protected $maxSurgeDataType = '';
  protected $maxUnavailableType = FixedOrPercent::class;
  protected $maxUnavailableDataType = '';
  
  public $minimalAction;
  
  public $mostDisruptiveAllowedAction;
  
  public $replacementMethod;
  
  public $type;

  
  public function setInstanceRedistributionType($instanceRedistributionType)
  {
    $this->instanceRedistributionType = $instanceRedistributionType;
  }
  
  public function getInstanceRedistributionType()
  {
    return $this->instanceRedistributionType;
  }
  
  public function setMaxSurge(FixedOrPercent $maxSurge)
  {
    $this->maxSurge = $maxSurge;
  }
  
  public function getMaxSurge()
  {
    return $this->maxSurge;
  }
  
  public function setMaxUnavailable(FixedOrPercent $maxUnavailable)
  {
    $this->maxUnavailable = $maxUnavailable;
  }
  
  public function getMaxUnavailable()
  {
    return $this->maxUnavailable;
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
  
  public function setReplacementMethod($replacementMethod)
  {
    $this->replacementMethod = $replacementMethod;
  }
  
  public function getReplacementMethod()
  {
    return $this->replacementMethod;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(InstanceGroupManagerUpdatePolicy::class, 'Google_Service_Compute_InstanceGroupManagerUpdatePolicy');

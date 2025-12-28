<?php


namespace Google\Service\CloudDeploy;

class AutomationResourceSelector extends \Google\Collection
{
  protected $collection_key = 'targets';
  protected $targetsType = TargetAttribute::class;
  protected $targetsDataType = 'array';

  
  public function setTargets($targets)
  {
    $this->targets = $targets;
  }
  
  public function getTargets()
  {
    return $this->targets;
  }
}


class_alias(AutomationResourceSelector::class, 'Google_Service_CloudDeploy_AutomationResourceSelector');

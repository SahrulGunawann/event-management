<?php


namespace Google\Service\Spanner;

class AsymmetricAutoscalingOption extends \Google\Model
{
  protected $overridesType = AutoscalingConfigOverrides::class;
  protected $overridesDataType = '';
  protected $replicaSelectionType = InstanceReplicaSelection::class;
  protected $replicaSelectionDataType = '';

  
  public function setOverrides(AutoscalingConfigOverrides $overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
  
  public function setReplicaSelection(InstanceReplicaSelection $replicaSelection)
  {
    $this->replicaSelection = $replicaSelection;
  }
  
  public function getReplicaSelection()
  {
    return $this->replicaSelection;
  }
}


class_alias(AsymmetricAutoscalingOption::class, 'Google_Service_Spanner_AsymmetricAutoscalingOption');

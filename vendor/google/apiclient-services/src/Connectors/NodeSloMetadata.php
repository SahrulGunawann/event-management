<?php


namespace Google\Service\Connectors;

class NodeSloMetadata extends \Google\Model
{
  
  public $location;
  
  public $nodeId;
  protected $perSliEligibilityType = PerSliSloEligibility::class;
  protected $perSliEligibilityDataType = '';

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNodeId($nodeId)
  {
    $this->nodeId = $nodeId;
  }
  
  public function getNodeId()
  {
    return $this->nodeId;
  }
  
  public function setPerSliEligibility(PerSliSloEligibility $perSliEligibility)
  {
    $this->perSliEligibility = $perSliEligibility;
  }
  
  public function getPerSliEligibility()
  {
    return $this->perSliEligibility;
  }
}


class_alias(NodeSloMetadata::class, 'Google_Service_Connectors_NodeSloMetadata');

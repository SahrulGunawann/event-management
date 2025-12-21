<?php


namespace Google\Service\Connectors;

class SloMetadata extends \Google\Collection
{
  protected $collection_key = 'nodes';
  protected $nodesType = NodeSloMetadata::class;
  protected $nodesDataType = 'array';
  protected $perSliEligibilityType = PerSliSloEligibility::class;
  protected $perSliEligibilityDataType = '';
  
  public $tier;

  
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  
  public function getNodes()
  {
    return $this->nodes;
  }
  
  public function setPerSliEligibility(PerSliSloEligibility $perSliEligibility)
  {
    $this->perSliEligibility = $perSliEligibility;
  }
  
  public function getPerSliEligibility()
  {
    return $this->perSliEligibility;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
}


class_alias(SloMetadata::class, 'Google_Service_Connectors_SloMetadata');

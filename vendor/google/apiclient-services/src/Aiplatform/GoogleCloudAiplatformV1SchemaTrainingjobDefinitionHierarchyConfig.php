<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHierarchyConfig extends \Google\Collection
{
  protected $collection_key = 'groupColumns';
  
  public $groupColumns;
  
  public $groupTemporalTotalWeight;
  
  public $groupTotalWeight;
  
  public $temporalTotalWeight;

  
  public function setGroupColumns($groupColumns)
  {
    $this->groupColumns = $groupColumns;
  }
  
  public function getGroupColumns()
  {
    return $this->groupColumns;
  }
  public function setGroupTemporalTotalWeight($groupTemporalTotalWeight)
  {
    $this->groupTemporalTotalWeight = $groupTemporalTotalWeight;
  }
  public function getGroupTemporalTotalWeight()
  {
    return $this->groupTemporalTotalWeight;
  }
  public function setGroupTotalWeight($groupTotalWeight)
  {
    $this->groupTotalWeight = $groupTotalWeight;
  }
  public function getGroupTotalWeight()
  {
    return $this->groupTotalWeight;
  }
  public function setTemporalTotalWeight($temporalTotalWeight)
  {
    $this->temporalTotalWeight = $temporalTotalWeight;
  }
  public function getTemporalTotalWeight()
  {
    return $this->temporalTotalWeight;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHierarchyConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionHierarchyConfig');

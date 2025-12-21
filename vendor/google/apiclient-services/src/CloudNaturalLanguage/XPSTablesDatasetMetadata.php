<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesDatasetMetadata extends \Google\Model
{
  
  public $mlUseColumnId;
  protected $primaryTableSpecType = XPSTableSpec::class;
  protected $primaryTableSpecDataType = '';
  protected $targetColumnCorrelationsType = XPSCorrelationStats::class;
  protected $targetColumnCorrelationsDataType = 'map';
  
  public $targetColumnId;
  
  public $weightColumnId;

  
  public function setMlUseColumnId($mlUseColumnId)
  {
    $this->mlUseColumnId = $mlUseColumnId;
  }
  
  public function getMlUseColumnId()
  {
    return $this->mlUseColumnId;
  }
  
  public function setPrimaryTableSpec(XPSTableSpec $primaryTableSpec)
  {
    $this->primaryTableSpec = $primaryTableSpec;
  }
  
  public function getPrimaryTableSpec()
  {
    return $this->primaryTableSpec;
  }
  
  public function setTargetColumnCorrelations($targetColumnCorrelations)
  {
    $this->targetColumnCorrelations = $targetColumnCorrelations;
  }
  
  public function getTargetColumnCorrelations()
  {
    return $this->targetColumnCorrelations;
  }
  
  public function setTargetColumnId($targetColumnId)
  {
    $this->targetColumnId = $targetColumnId;
  }
  
  public function getTargetColumnId()
  {
    return $this->targetColumnId;
  }
  
  public function setWeightColumnId($weightColumnId)
  {
    $this->weightColumnId = $weightColumnId;
  }
  
  public function getWeightColumnId()
  {
    return $this->weightColumnId;
  }
}


class_alias(XPSTablesDatasetMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSTablesDatasetMetadata');

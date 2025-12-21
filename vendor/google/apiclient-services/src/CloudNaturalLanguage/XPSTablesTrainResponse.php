<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesTrainResponse extends \Google\Collection
{
  protected $collection_key = 'tablesModelColumnInfo';
  protected $modelStructureType = XPSTablesModelStructure::class;
  protected $modelStructureDataType = '';
  protected $predictionSampleRowsType = XPSRow::class;
  protected $predictionSampleRowsDataType = 'array';
  protected $tablesModelColumnInfoType = XPSTablesModelColumnInfo::class;
  protected $tablesModelColumnInfoDataType = 'array';
  
  public $trainCostMilliNodeHours;

  
  public function setModelStructure(XPSTablesModelStructure $modelStructure)
  {
    $this->modelStructure = $modelStructure;
  }
  
  public function getModelStructure()
  {
    return $this->modelStructure;
  }
  
  public function setPredictionSampleRows($predictionSampleRows)
  {
    $this->predictionSampleRows = $predictionSampleRows;
  }
  
  public function getPredictionSampleRows()
  {
    return $this->predictionSampleRows;
  }
  
  public function setTablesModelColumnInfo($tablesModelColumnInfo)
  {
    $this->tablesModelColumnInfo = $tablesModelColumnInfo;
  }
  
  public function getTablesModelColumnInfo()
  {
    return $this->tablesModelColumnInfo;
  }
  
  public function setTrainCostMilliNodeHours($trainCostMilliNodeHours)
  {
    $this->trainCostMilliNodeHours = $trainCostMilliNodeHours;
  }
  
  public function getTrainCostMilliNodeHours()
  {
    return $this->trainCostMilliNodeHours;
  }
}


class_alias(XPSTablesTrainResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTablesTrainResponse');

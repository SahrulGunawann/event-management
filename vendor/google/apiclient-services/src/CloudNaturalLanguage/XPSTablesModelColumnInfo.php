<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesModelColumnInfo extends \Google\Model
{
  
  public $columnId;
  
  public $featureImportance;

  
  public function setColumnId($columnId)
  {
    $this->columnId = $columnId;
  }
  
  public function getColumnId()
  {
    return $this->columnId;
  }
  
  public function setFeatureImportance($featureImportance)
  {
    $this->featureImportance = $featureImportance;
  }
  
  public function getFeatureImportance()
  {
    return $this->featureImportance;
  }
}


class_alias(XPSTablesModelColumnInfo::class, 'Google_Service_CloudNaturalLanguage_XPSTablesModelColumnInfo');

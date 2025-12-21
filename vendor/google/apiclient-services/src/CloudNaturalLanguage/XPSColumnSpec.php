<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSColumnSpec extends \Google\Collection
{
  protected $collection_key = 'topCorrelatedColumns';
  
  public $columnId;
  protected $dataStatsType = XPSDataStats::class;
  protected $dataStatsDataType = '';
  protected $dataTypeType = XPSDataType::class;
  protected $dataTypeDataType = '';
  
  public $displayName;
  protected $forecastingMetadataType = XPSColumnSpecForecastingMetadata::class;
  protected $forecastingMetadataDataType = '';
  protected $topCorrelatedColumnsType = XPSColumnSpecCorrelatedColumn::class;
  protected $topCorrelatedColumnsDataType = 'array';

  
  public function setColumnId($columnId)
  {
    $this->columnId = $columnId;
  }
  
  public function getColumnId()
  {
    return $this->columnId;
  }
  
  public function setDataStats(XPSDataStats $dataStats)
  {
    $this->dataStats = $dataStats;
  }
  
  public function getDataStats()
  {
    return $this->dataStats;
  }
  
  public function setDataType(XPSDataType $dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setForecastingMetadata(XPSColumnSpecForecastingMetadata $forecastingMetadata)
  {
    $this->forecastingMetadata = $forecastingMetadata;
  }
  
  public function getForecastingMetadata()
  {
    return $this->forecastingMetadata;
  }
  
  public function setTopCorrelatedColumns($topCorrelatedColumns)
  {
    $this->topCorrelatedColumns = $topCorrelatedColumns;
  }
  
  public function getTopCorrelatedColumns()
  {
    return $this->topCorrelatedColumns;
  }
}


class_alias(XPSColumnSpec::class, 'Google_Service_CloudNaturalLanguage_XPSColumnSpec');

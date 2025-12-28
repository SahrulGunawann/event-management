<?php


namespace Google\Service\Sheets;

class ScorecardChartSpec extends \Google\Model
{
  
  public const AGGREGATE_TYPE_CHART_AGGREGATE_TYPE_UNSPECIFIED = 'CHART_AGGREGATE_TYPE_UNSPECIFIED';
  
  public const AGGREGATE_TYPE_AVERAGE = 'AVERAGE';
  
  public const AGGREGATE_TYPE_COUNT = 'COUNT';
  
  public const AGGREGATE_TYPE_MAX = 'MAX';
  
  public const AGGREGATE_TYPE_MEDIAN = 'MEDIAN';
  
  public const AGGREGATE_TYPE_MIN = 'MIN';
  
  public const AGGREGATE_TYPE_SUM = 'SUM';
  
  public const NUMBER_FORMAT_SOURCE_CHART_NUMBER_FORMAT_SOURCE_UNDEFINED = 'CHART_NUMBER_FORMAT_SOURCE_UNDEFINED';
  
  public const NUMBER_FORMAT_SOURCE_FROM_DATA = 'FROM_DATA';
  
  public const NUMBER_FORMAT_SOURCE_CUSTOM = 'CUSTOM';
  
  public $aggregateType;
  protected $baselineValueDataType = ChartData::class;
  protected $baselineValueDataDataType = '';
  protected $baselineValueFormatType = BaselineValueFormat::class;
  protected $baselineValueFormatDataType = '';
  protected $customFormatOptionsType = ChartCustomNumberFormatOptions::class;
  protected $customFormatOptionsDataType = '';
  protected $keyValueDataType = ChartData::class;
  protected $keyValueDataDataType = '';
  protected $keyValueFormatType = KeyValueFormat::class;
  protected $keyValueFormatDataType = '';
  
  public $numberFormatSource;
  
  public $scaleFactor;

  
  public function setAggregateType($aggregateType)
  {
    $this->aggregateType = $aggregateType;
  }
  
  public function getAggregateType()
  {
    return $this->aggregateType;
  }
  
  public function setBaselineValueData(ChartData $baselineValueData)
  {
    $this->baselineValueData = $baselineValueData;
  }
  
  public function getBaselineValueData()
  {
    return $this->baselineValueData;
  }
  
  public function setBaselineValueFormat(BaselineValueFormat $baselineValueFormat)
  {
    $this->baselineValueFormat = $baselineValueFormat;
  }
  
  public function getBaselineValueFormat()
  {
    return $this->baselineValueFormat;
  }
  
  public function setCustomFormatOptions(ChartCustomNumberFormatOptions $customFormatOptions)
  {
    $this->customFormatOptions = $customFormatOptions;
  }
  
  public function getCustomFormatOptions()
  {
    return $this->customFormatOptions;
  }
  
  public function setKeyValueData(ChartData $keyValueData)
  {
    $this->keyValueData = $keyValueData;
  }
  
  public function getKeyValueData()
  {
    return $this->keyValueData;
  }
  
  public function setKeyValueFormat(KeyValueFormat $keyValueFormat)
  {
    $this->keyValueFormat = $keyValueFormat;
  }
  
  public function getKeyValueFormat()
  {
    return $this->keyValueFormat;
  }
  
  public function setNumberFormatSource($numberFormatSource)
  {
    $this->numberFormatSource = $numberFormatSource;
  }
  
  public function getNumberFormatSource()
  {
    return $this->numberFormatSource;
  }
  public function setScaleFactor($scaleFactor)
  {
    $this->scaleFactor = $scaleFactor;
  }
  public function getScaleFactor()
  {
    return $this->scaleFactor;
  }
}


class_alias(ScorecardChartSpec::class, 'Google_Service_Sheets_ScorecardChartSpec');

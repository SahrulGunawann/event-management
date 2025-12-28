<?php


namespace Google\Service\Spanner;

class KeyRangeInfo extends \Google\Collection
{
  protected $collection_key = 'contextValues';
  protected $contextValuesType = ContextValue::class;
  protected $contextValuesDataType = 'array';
  
  public $endKeyIndex;
  protected $infoType = LocalizedString::class;
  protected $infoDataType = '';
  
  public $keysCount;
  protected $metricType = LocalizedString::class;
  protected $metricDataType = '';
  
  public $startKeyIndex;
  
  public $timeOffset;
  protected $unitType = LocalizedString::class;
  protected $unitDataType = '';
  
  public $value;

  
  public function setContextValues($contextValues)
  {
    $this->contextValues = $contextValues;
  }
  
  public function getContextValues()
  {
    return $this->contextValues;
  }
  
  public function setEndKeyIndex($endKeyIndex)
  {
    $this->endKeyIndex = $endKeyIndex;
  }
  
  public function getEndKeyIndex()
  {
    return $this->endKeyIndex;
  }
  
  public function setInfo(LocalizedString $info)
  {
    $this->info = $info;
  }
  
  public function getInfo()
  {
    return $this->info;
  }
  
  public function setKeysCount($keysCount)
  {
    $this->keysCount = $keysCount;
  }
  
  public function getKeysCount()
  {
    return $this->keysCount;
  }
  
  public function setMetric(LocalizedString $metric)
  {
    $this->metric = $metric;
  }
  
  public function getMetric()
  {
    return $this->metric;
  }
  
  public function setStartKeyIndex($startKeyIndex)
  {
    $this->startKeyIndex = $startKeyIndex;
  }
  
  public function getStartKeyIndex()
  {
    return $this->startKeyIndex;
  }
  
  public function setTimeOffset($timeOffset)
  {
    $this->timeOffset = $timeOffset;
  }
  
  public function getTimeOffset()
  {
    return $this->timeOffset;
  }
  
  public function setUnit(LocalizedString $unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(KeyRangeInfo::class, 'Google_Service_Spanner_KeyRangeInfo');

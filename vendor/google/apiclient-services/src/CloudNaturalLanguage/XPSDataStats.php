<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSDataStats extends \Google\Model
{
  protected $arrayStatsType = XPSArrayStats::class;
  protected $arrayStatsDataType = '';
  protected $categoryStatsType = XPSCategoryStats::class;
  protected $categoryStatsDataType = '';
  
  public $distinctValueCount;
  protected $float64StatsType = XPSFloat64Stats::class;
  protected $float64StatsDataType = '';
  
  public $nullValueCount;
  protected $stringStatsType = XPSStringStats::class;
  protected $stringStatsDataType = '';
  protected $structStatsType = XPSStructStats::class;
  protected $structStatsDataType = '';
  protected $timestampStatsType = XPSTimestampStats::class;
  protected $timestampStatsDataType = '';
  
  public $validValueCount;

  
  public function setArrayStats(XPSArrayStats $arrayStats)
  {
    $this->arrayStats = $arrayStats;
  }
  
  public function getArrayStats()
  {
    return $this->arrayStats;
  }
  
  public function setCategoryStats(XPSCategoryStats $categoryStats)
  {
    $this->categoryStats = $categoryStats;
  }
  
  public function getCategoryStats()
  {
    return $this->categoryStats;
  }
  
  public function setDistinctValueCount($distinctValueCount)
  {
    $this->distinctValueCount = $distinctValueCount;
  }
  
  public function getDistinctValueCount()
  {
    return $this->distinctValueCount;
  }
  
  public function setFloat64Stats(XPSFloat64Stats $float64Stats)
  {
    $this->float64Stats = $float64Stats;
  }
  
  public function getFloat64Stats()
  {
    return $this->float64Stats;
  }
  
  public function setNullValueCount($nullValueCount)
  {
    $this->nullValueCount = $nullValueCount;
  }
  
  public function getNullValueCount()
  {
    return $this->nullValueCount;
  }
  
  public function setStringStats(XPSStringStats $stringStats)
  {
    $this->stringStats = $stringStats;
  }
  
  public function getStringStats()
  {
    return $this->stringStats;
  }
  
  public function setStructStats(XPSStructStats $structStats)
  {
    $this->structStats = $structStats;
  }
  
  public function getStructStats()
  {
    return $this->structStats;
  }
  
  public function setTimestampStats(XPSTimestampStats $timestampStats)
  {
    $this->timestampStats = $timestampStats;
  }
  
  public function getTimestampStats()
  {
    return $this->timestampStats;
  }
  
  public function setValidValueCount($validValueCount)
  {
    $this->validValueCount = $validValueCount;
  }
  
  public function getValidValueCount()
  {
    return $this->validValueCount;
  }
}


class_alias(XPSDataStats::class, 'Google_Service_CloudNaturalLanguage_XPSDataStats');

<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSStructStats extends \Google\Model
{
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $fieldStatsType = XPSDataStats::class;
  protected $fieldStatsDataType = 'map';

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setFieldStats($fieldStats)
  {
    $this->fieldStats = $fieldStats;
  }
  
  public function getFieldStats()
  {
    return $this->fieldStats;
  }
}


class_alias(XPSStructStats::class, 'Google_Service_CloudNaturalLanguage_XPSStructStats');

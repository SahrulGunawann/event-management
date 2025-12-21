<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSColumnSpecCorrelatedColumn extends \Google\Model
{
  
  public $columnId;
  protected $correlationStatsType = XPSCorrelationStats::class;
  protected $correlationStatsDataType = '';

  
  public function setColumnId($columnId)
  {
    $this->columnId = $columnId;
  }
  
  public function getColumnId()
  {
    return $this->columnId;
  }
  
  public function setCorrelationStats(XPSCorrelationStats $correlationStats)
  {
    $this->correlationStats = $correlationStats;
  }
  
  public function getCorrelationStats()
  {
    return $this->correlationStats;
  }
}


class_alias(XPSColumnSpecCorrelatedColumn::class, 'Google_Service_CloudNaturalLanguage_XPSColumnSpecCorrelatedColumn');

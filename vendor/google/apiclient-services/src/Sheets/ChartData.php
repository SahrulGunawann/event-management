<?php


namespace Google\Service\Sheets;

class ChartData extends \Google\Model
{
  
  public const AGGREGATE_TYPE_CHART_AGGREGATE_TYPE_UNSPECIFIED = 'CHART_AGGREGATE_TYPE_UNSPECIFIED';
  
  public const AGGREGATE_TYPE_AVERAGE = 'AVERAGE';
  
  public const AGGREGATE_TYPE_COUNT = 'COUNT';
  
  public const AGGREGATE_TYPE_MAX = 'MAX';
  
  public const AGGREGATE_TYPE_MEDIAN = 'MEDIAN';
  
  public const AGGREGATE_TYPE_MIN = 'MIN';
  
  public const AGGREGATE_TYPE_SUM = 'SUM';
  
  public $aggregateType;
  protected $columnReferenceType = DataSourceColumnReference::class;
  protected $columnReferenceDataType = '';
  protected $groupRuleType = ChartGroupRule::class;
  protected $groupRuleDataType = '';
  protected $sourceRangeType = ChartSourceRange::class;
  protected $sourceRangeDataType = '';

  
  public function setAggregateType($aggregateType)
  {
    $this->aggregateType = $aggregateType;
  }
  
  public function getAggregateType()
  {
    return $this->aggregateType;
  }
  
  public function setColumnReference(DataSourceColumnReference $columnReference)
  {
    $this->columnReference = $columnReference;
  }
  
  public function getColumnReference()
  {
    return $this->columnReference;
  }
  
  public function setGroupRule(ChartGroupRule $groupRule)
  {
    $this->groupRule = $groupRule;
  }
  
  public function getGroupRule()
  {
    return $this->groupRule;
  }
  
  public function setSourceRange(ChartSourceRange $sourceRange)
  {
    $this->sourceRange = $sourceRange;
  }
  
  public function getSourceRange()
  {
    return $this->sourceRange;
  }
}


class_alias(ChartData::class, 'Google_Service_Sheets_ChartData');

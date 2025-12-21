<?php


namespace Google\Service\Bigquery;

class RangePartitioning extends \Google\Model
{
  
  public $field;
  protected $rangeType = RangePartitioningRange::class;
  protected $rangeDataType = '';

  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setRange(RangePartitioningRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(RangePartitioning::class, 'Google_Service_Bigquery_RangePartitioning');

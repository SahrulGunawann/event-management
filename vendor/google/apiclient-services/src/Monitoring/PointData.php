<?php


namespace Google\Service\Monitoring;

class PointData extends \Google\Collection
{
  protected $collection_key = 'values';
  protected $timeIntervalType = TimeInterval::class;
  protected $timeIntervalDataType = '';
  protected $valuesType = TypedValue::class;
  protected $valuesDataType = 'array';

  
  public function setTimeInterval(TimeInterval $timeInterval)
  {
    $this->timeInterval = $timeInterval;
  }
  
  public function getTimeInterval()
  {
    return $this->timeInterval;
  }
  
  public function setValues($values)
  {
    $this->values = $values;
  }
  
  public function getValues()
  {
    return $this->values;
  }
}


class_alias(PointData::class, 'Google_Service_Monitoring_PointData');

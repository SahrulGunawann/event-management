<?php


namespace Google\Service\Monitoring;

class TimeSeriesData extends \Google\Collection
{
  protected $collection_key = 'pointData';
  protected $labelValuesType = LabelValue::class;
  protected $labelValuesDataType = 'array';
  protected $pointDataType = PointData::class;
  protected $pointDataDataType = 'array';

  
  public function setLabelValues($labelValues)
  {
    $this->labelValues = $labelValues;
  }
  
  public function getLabelValues()
  {
    return $this->labelValues;
  }
  
  public function setPointData($pointData)
  {
    $this->pointData = $pointData;
  }
  
  public function getPointData()
  {
    return $this->pointData;
  }
}


class_alias(TimeSeriesData::class, 'Google_Service_Monitoring_TimeSeriesData');

<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1TimeFilter extends \Google\Model
{
  
  public const TIME_FIELD_TIME_FIELD_UNSPECIFIED = 'TIME_FIELD_UNSPECIFIED';
  
  public const TIME_FIELD_CREATE_TIME = 'CREATE_TIME';
  
  public const TIME_FIELD_UPDATE_TIME = 'UPDATE_TIME';
  
  public const TIME_FIELD_DISPOSITION_TIME = 'DISPOSITION_TIME';
  
  public $timeField;
  protected $timeRangeType = GoogleTypeInterval::class;
  protected $timeRangeDataType = '';

  
  public function setTimeField($timeField)
  {
    $this->timeField = $timeField;
  }
  
  public function getTimeField()
  {
    return $this->timeField;
  }
  
  public function setTimeRange(GoogleTypeInterval $timeRange)
  {
    $this->timeRange = $timeRange;
  }
  
  public function getTimeRange()
  {
    return $this->timeRange;
  }
}


class_alias(GoogleCloudContentwarehouseV1TimeFilter::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1TimeFilter');

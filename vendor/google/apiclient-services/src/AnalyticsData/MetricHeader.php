<?php


namespace Google\Service\AnalyticsData;

class MetricHeader extends \Google\Model
{
  
  public const TYPE_METRIC_TYPE_UNSPECIFIED = 'METRIC_TYPE_UNSPECIFIED';
  
  public const TYPE_TYPE_INTEGER = 'TYPE_INTEGER';
  
  public const TYPE_TYPE_FLOAT = 'TYPE_FLOAT';
  
  public const TYPE_TYPE_SECONDS = 'TYPE_SECONDS';
  
  public const TYPE_TYPE_MILLISECONDS = 'TYPE_MILLISECONDS';
  
  public const TYPE_TYPE_MINUTES = 'TYPE_MINUTES';
  
  public const TYPE_TYPE_HOURS = 'TYPE_HOURS';
  
  public const TYPE_TYPE_STANDARD = 'TYPE_STANDARD';
  
  public const TYPE_TYPE_CURRENCY = 'TYPE_CURRENCY';
  
  public const TYPE_TYPE_FEET = 'TYPE_FEET';
  
  public const TYPE_TYPE_MILES = 'TYPE_MILES';
  
  public const TYPE_TYPE_METERS = 'TYPE_METERS';
  
  public const TYPE_TYPE_KILOMETERS = 'TYPE_KILOMETERS';
  
  public $name;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(MetricHeader::class, 'Google_Service_AnalyticsData_MetricHeader');

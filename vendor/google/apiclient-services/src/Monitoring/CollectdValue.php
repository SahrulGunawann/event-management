<?php


namespace Google\Service\Monitoring;

class CollectdValue extends \Google\Model
{
  
  public const DATA_SOURCE_TYPE_UNSPECIFIED_DATA_SOURCE_TYPE = 'UNSPECIFIED_DATA_SOURCE_TYPE';
  
  public const DATA_SOURCE_TYPE_GAUGE = 'GAUGE';
  
  public const DATA_SOURCE_TYPE_COUNTER = 'COUNTER';
  
  public const DATA_SOURCE_TYPE_DERIVE = 'DERIVE';
  
  public const DATA_SOURCE_TYPE_ABSOLUTE = 'ABSOLUTE';
  
  public $dataSourceName;
  
  public $dataSourceType;
  protected $valueType = TypedValue::class;
  protected $valueDataType = '';

  
  public function setDataSourceName($dataSourceName)
  {
    $this->dataSourceName = $dataSourceName;
  }
  
  public function getDataSourceName()
  {
    return $this->dataSourceName;
  }
  
  public function setDataSourceType($dataSourceType)
  {
    $this->dataSourceType = $dataSourceType;
  }
  
  public function getDataSourceType()
  {
    return $this->dataSourceType;
  }
  
  public function setValue(TypedValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CollectdValue::class, 'Google_Service_Monitoring_CollectdValue');

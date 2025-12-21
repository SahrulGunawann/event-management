<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TimeSeriesData extends \Google\Collection
{
  
  public const VALUE_TYPE_VALUE_TYPE_UNSPECIFIED = 'VALUE_TYPE_UNSPECIFIED';
  
  public const VALUE_TYPE_SCALAR = 'SCALAR';
  
  public const VALUE_TYPE_TENSOR = 'TENSOR';
  
  public const VALUE_TYPE_BLOB_SEQUENCE = 'BLOB_SEQUENCE';
  protected $collection_key = 'values';
  
  public $tensorboardTimeSeriesId;
  
  public $valueType;
  protected $valuesType = GoogleCloudAiplatformV1TimeSeriesDataPoint::class;
  protected $valuesDataType = 'array';

  
  public function setTensorboardTimeSeriesId($tensorboardTimeSeriesId)
  {
    $this->tensorboardTimeSeriesId = $tensorboardTimeSeriesId;
  }
  
  public function getTensorboardTimeSeriesId()
  {
    return $this->tensorboardTimeSeriesId;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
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


class_alias(GoogleCloudAiplatformV1TimeSeriesData::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TimeSeriesData');

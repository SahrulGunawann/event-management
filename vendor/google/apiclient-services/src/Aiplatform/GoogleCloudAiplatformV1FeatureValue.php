<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureValue extends \Google\Model
{
  protected $boolArrayValueType = GoogleCloudAiplatformV1BoolArray::class;
  protected $boolArrayValueDataType = '';
  
  public $boolValue;
  
  public $bytesValue;
  protected $doubleArrayValueType = GoogleCloudAiplatformV1DoubleArray::class;
  protected $doubleArrayValueDataType = '';
  
  public $doubleValue;
  protected $int64ArrayValueType = GoogleCloudAiplatformV1Int64Array::class;
  protected $int64ArrayValueDataType = '';
  
  public $int64Value;
  protected $metadataType = GoogleCloudAiplatformV1FeatureValueMetadata::class;
  protected $metadataDataType = '';
  protected $stringArrayValueType = GoogleCloudAiplatformV1StringArray::class;
  protected $stringArrayValueDataType = '';
  
  public $stringValue;
  protected $structValueType = GoogleCloudAiplatformV1StructValue::class;
  protected $structValueDataType = '';

  
  public function setBoolArrayValue(GoogleCloudAiplatformV1BoolArray $boolArrayValue)
  {
    $this->boolArrayValue = $boolArrayValue;
  }
  
  public function getBoolArrayValue()
  {
    return $this->boolArrayValue;
  }
  
  public function setBoolValue($boolValue)
  {
    $this->boolValue = $boolValue;
  }
  
  public function getBoolValue()
  {
    return $this->boolValue;
  }
  
  public function setBytesValue($bytesValue)
  {
    $this->bytesValue = $bytesValue;
  }
  
  public function getBytesValue()
  {
    return $this->bytesValue;
  }
  
  public function setDoubleArrayValue(GoogleCloudAiplatformV1DoubleArray $doubleArrayValue)
  {
    $this->doubleArrayValue = $doubleArrayValue;
  }
  
  public function getDoubleArrayValue()
  {
    return $this->doubleArrayValue;
  }
  public function setDoubleValue($doubleValue)
  {
    $this->doubleValue = $doubleValue;
  }
  public function getDoubleValue()
  {
    return $this->doubleValue;
  }
  
  public function setInt64ArrayValue(GoogleCloudAiplatformV1Int64Array $int64ArrayValue)
  {
    $this->int64ArrayValue = $int64ArrayValue;
  }
  
  public function getInt64ArrayValue()
  {
    return $this->int64ArrayValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setMetadata(GoogleCloudAiplatformV1FeatureValueMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setStringArrayValue(GoogleCloudAiplatformV1StringArray $stringArrayValue)
  {
    $this->stringArrayValue = $stringArrayValue;
  }
  
  public function getStringArrayValue()
  {
    return $this->stringArrayValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setStructValue(GoogleCloudAiplatformV1StructValue $structValue)
  {
    $this->structValue = $structValue;
  }
  
  public function getStructValue()
  {
    return $this->structValue;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureValue::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureValue');

<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1MapValueEntry extends \Google\Model
{
  protected $keyType = GoogleCloudDatapipelinesV1FieldValue::class;
  protected $keyDataType = '';
  protected $valueType = GoogleCloudDatapipelinesV1FieldValue::class;
  protected $valueDataType = '';

  
  public function setKey(GoogleCloudDatapipelinesV1FieldValue $key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setValue(GoogleCloudDatapipelinesV1FieldValue $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudDatapipelinesV1MapValueEntry::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1MapValueEntry');

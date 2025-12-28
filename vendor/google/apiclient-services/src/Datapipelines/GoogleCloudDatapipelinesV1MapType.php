<?php


namespace Google\Service\Datapipelines;

class GoogleCloudDatapipelinesV1MapType extends \Google\Model
{
  protected $mapKeyTypeType = GoogleCloudDatapipelinesV1FieldType::class;
  protected $mapKeyTypeDataType = '';
  protected $mapValueTypeType = GoogleCloudDatapipelinesV1FieldType::class;
  protected $mapValueTypeDataType = '';

  
  public function setMapKeyType(GoogleCloudDatapipelinesV1FieldType $mapKeyType)
  {
    $this->mapKeyType = $mapKeyType;
  }
  
  public function getMapKeyType()
  {
    return $this->mapKeyType;
  }
  
  public function setMapValueType(GoogleCloudDatapipelinesV1FieldType $mapValueType)
  {
    $this->mapValueType = $mapValueType;
  }
  
  public function getMapValueType()
  {
    return $this->mapValueType;
  }
}


class_alias(GoogleCloudDatapipelinesV1MapType::class, 'Google_Service_Datapipelines_GoogleCloudDatapipelinesV1MapType');

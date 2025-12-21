<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1QueryParam extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_BOOL = 'BOOL';
  
  public const DATA_TYPE_INTEGER = 'INTEGER';
  
  public const DATA_TYPE_FLOAT = 'FLOAT';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_UUID = 'UUID';
  
  public $count;
  
  public $dataType;
  
  public $name;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApihubV1QueryParam::class, 'Google_Service_APIhub_GoogleCloudApihubV1QueryParam');

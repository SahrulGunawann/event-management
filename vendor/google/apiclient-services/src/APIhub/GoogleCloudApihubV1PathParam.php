<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1PathParam extends \Google\Model
{
  
  public const DATA_TYPE_DATA_TYPE_UNSPECIFIED = 'DATA_TYPE_UNSPECIFIED';
  
  public const DATA_TYPE_BOOL = 'BOOL';
  
  public const DATA_TYPE_INTEGER = 'INTEGER';
  
  public const DATA_TYPE_FLOAT = 'FLOAT';
  
  public const DATA_TYPE_STRING = 'STRING';
  
  public const DATA_TYPE_UUID = 'UUID';
  
  public $dataType;
  
  public $position;

  
  public function setDataType($dataType)
  {
    $this->dataType = $dataType;
  }
  
  public function getDataType()
  {
    return $this->dataType;
  }
  
  public function setPosition($position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
}


class_alias(GoogleCloudApihubV1PathParam::class, 'Google_Service_APIhub_GoogleCloudApihubV1PathParam');

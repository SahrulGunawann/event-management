<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1DataCollectorConfig extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INTEGER = 'INTEGER';
  
  public const TYPE_FLOAT = 'FLOAT';
  
  public const TYPE_STRING = 'STRING';
  
  public const TYPE_BOOLEAN = 'BOOLEAN';
  
  public const TYPE_DATETIME = 'DATETIME';
  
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


class_alias(GoogleCloudApigeeV1DataCollectorConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1DataCollectorConfig');

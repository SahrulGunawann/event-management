<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1MapProperty extends \Google\Model
{
  protected $fieldsType = GoogleCloudContentwarehouseV1Value::class;
  protected $fieldsDataType = 'map';

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
}


class_alias(GoogleCloudContentwarehouseV1MapProperty::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1MapProperty');

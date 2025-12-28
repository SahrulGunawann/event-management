<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ReportProperty extends \Google\Collection
{
  protected $collection_key = 'value';
  
  public $property;
  protected $valueType = GoogleCloudApigeeV1Attribute::class;
  protected $valueDataType = 'array';

  
  public function setProperty($property)
  {
    $this->property = $property;
  }
  
  public function getProperty()
  {
    return $this->property;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudApigeeV1ReportProperty::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ReportProperty');

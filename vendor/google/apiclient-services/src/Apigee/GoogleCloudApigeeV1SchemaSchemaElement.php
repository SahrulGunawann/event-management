<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SchemaSchemaElement extends \Google\Model
{
  
  public $name;
  protected $propertiesType = GoogleCloudApigeeV1SchemaSchemaProperty::class;
  protected $propertiesDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties(GoogleCloudApigeeV1SchemaSchemaProperty $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(GoogleCloudApigeeV1SchemaSchemaElement::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SchemaSchemaElement');

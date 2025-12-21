<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentSchemaEntityType extends \Google\Collection
{
  protected $collection_key = 'properties';
  
  public $baseTypes;
  
  public $displayName;
  protected $enumValuesType = GoogleCloudDocumentaiV1DocumentSchemaEntityTypeEnumValues::class;
  protected $enumValuesDataType = '';
  
  public $name;
  protected $propertiesType = GoogleCloudDocumentaiV1DocumentSchemaEntityTypeProperty::class;
  protected $propertiesDataType = 'array';

  
  public function setBaseTypes($baseTypes)
  {
    $this->baseTypes = $baseTypes;
  }
  
  public function getBaseTypes()
  {
    return $this->baseTypes;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnumValues(GoogleCloudDocumentaiV1DocumentSchemaEntityTypeEnumValues $enumValues)
  {
    $this->enumValues = $enumValues;
  }
  
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentSchemaEntityType::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentSchemaEntityType');

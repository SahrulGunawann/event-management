<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SchemaEntityType extends \Google\Collection
{
  protected $collection_key = 'properties';
  public $baseType;
  public $description;
  public $enumValues;
  public $occurrenceType;
  protected $propertiesType = GoogleCloudDocumentaiV1SchemaEntityType::class;
  protected $propertiesDataType = 'array';
  public $source;
  public $type;

  public function setBaseType($baseType)
  {
    $this->baseType = $baseType;
  }
  public function getBaseType()
  {
    return $this->baseType;
  }
  public function setDescription($description)
  {
    $this->description = $description;
  }
  public function getDescription()
  {
    return $this->description;
  }
  public function setEnumValues($enumValues)
  {
    $this->enumValues = $enumValues;
  }
  public function getEnumValues()
  {
    return $this->enumValues;
  }
  public function setOccurrenceType($occurrenceType)
  {
    $this->occurrenceType = $occurrenceType;
  }
  public function getOccurrenceType()
  {
    return $this->occurrenceType;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  public function setSource($source)
  {
    $this->source = $source;
  }
  public function getSource()
  {
    return $this->source;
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


class_alias(GoogleCloudDocumentaiV1SchemaEntityType::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SchemaEntityType');

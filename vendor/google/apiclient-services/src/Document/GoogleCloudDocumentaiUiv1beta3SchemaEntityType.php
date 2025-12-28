<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3SchemaEntityType extends \Google\Collection
{
  
  public const METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  
  public const METHOD_EXTRACT = 'EXTRACT';
  
  public const METHOD_DERIVE = 'DERIVE';
  
  public const OCCURRENCE_TYPE_OCCURRENCE_TYPE_UNSPECIFIED = 'OCCURRENCE_TYPE_UNSPECIFIED';
  
  public const OCCURRENCE_TYPE_OPTIONAL_ONCE = 'OPTIONAL_ONCE';
  
  public const OCCURRENCE_TYPE_OPTIONAL_MULTIPLE = 'OPTIONAL_MULTIPLE';
  
  public const OCCURRENCE_TYPE_REQUIRED_ONCE = 'REQUIRED_ONCE';
  
  public const OCCURRENCE_TYPE_REQUIRED_MULTIPLE = 'REQUIRED_MULTIPLE';
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_PREDEFINED = 'PREDEFINED';
  
  public const SOURCE_USER_INPUT = 'USER_INPUT';
  protected $collection_key = 'properties';
  
  public $baseType;
  
  public $description;
  
  public $enumValues;
  
  public $hide;
  
  public $method;
  
  public $occurrenceType;
  protected $propertiesType = GoogleCloudDocumentaiUiv1beta3SchemaEntityType::class;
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
  
  public function setHide($hide)
  {
    $this->hide = $hide;
  }
  
  public function getHide()
  {
    return $this->hide;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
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


class_alias(GoogleCloudDocumentaiUiv1beta3SchemaEntityType::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3SchemaEntityType');

<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeProperty extends \Google\Model
{
  
  public const METHOD_METHOD_UNSPECIFIED = 'METHOD_UNSPECIFIED';
  
  public const METHOD_EXTRACT = 'EXTRACT';
  
  public const METHOD_DERIVE = 'DERIVE';
  
  public const OCCURRENCE_TYPE_OCCURRENCE_TYPE_UNSPECIFIED = 'OCCURRENCE_TYPE_UNSPECIFIED';
  
  public const OCCURRENCE_TYPE_OPTIONAL_ONCE = 'OPTIONAL_ONCE';
  
  public const OCCURRENCE_TYPE_OPTIONAL_MULTIPLE = 'OPTIONAL_MULTIPLE';
  
  public const OCCURRENCE_TYPE_REQUIRED_ONCE = 'REQUIRED_ONCE';
  
  public const OCCURRENCE_TYPE_REQUIRED_MULTIPLE = 'REQUIRED_MULTIPLE';
  
  public $description;
  
  public $displayName;
  
  public $method;
  
  public $name;
  
  public $occurrenceType;
  protected $propertyMetadataType = GoogleCloudDocumentaiV1beta3PropertyMetadata::class;
  protected $propertyMetadataDataType = '';
  
  public $valueType;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMethod($method)
  {
    $this->method = $method;
  }
  
  public function getMethod()
  {
    return $this->method;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOccurrenceType($occurrenceType)
  {
    $this->occurrenceType = $occurrenceType;
  }
  
  public function getOccurrenceType()
  {
    return $this->occurrenceType;
  }
  
  public function setPropertyMetadata(GoogleCloudDocumentaiV1beta3PropertyMetadata $propertyMetadata)
  {
    $this->propertyMetadata = $propertyMetadata;
  }
  
  public function getPropertyMetadata()
  {
    return $this->propertyMetadata;
  }
  
  public function setValueType($valueType)
  {
    $this->valueType = $valueType;
  }
  
  public function getValueType()
  {
    return $this->valueType;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeProperty::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DocumentSchemaEntityTypeProperty');

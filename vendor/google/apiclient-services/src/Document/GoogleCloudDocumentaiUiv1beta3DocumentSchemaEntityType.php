<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityType extends \Google\Collection
{
  protected $collection_key = 'properties';
  
  public $baseTypes;
  
  public $description;
  
  public $displayName;
  protected $entityTypeMetadataType = GoogleCloudDocumentaiUiv1beta3EntityTypeMetadata::class;
  protected $entityTypeMetadataDataType = '';
  protected $enumValuesType = GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityTypeEnumValues::class;
  protected $enumValuesDataType = '';
  
  public $name;
  protected $propertiesType = GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityTypeProperty::class;
  protected $propertiesDataType = 'array';

  
  public function setBaseTypes($baseTypes)
  {
    $this->baseTypes = $baseTypes;
  }
  
  public function getBaseTypes()
  {
    return $this->baseTypes;
  }
  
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
  
  public function setEntityTypeMetadata(GoogleCloudDocumentaiUiv1beta3EntityTypeMetadata $entityTypeMetadata)
  {
    $this->entityTypeMetadata = $entityTypeMetadata;
  }
  
  public function getEntityTypeMetadata()
  {
    return $this->entityTypeMetadata;
  }
  
  public function setEnumValues(GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityTypeEnumValues $enumValues)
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


class_alias(GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityType::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityType');

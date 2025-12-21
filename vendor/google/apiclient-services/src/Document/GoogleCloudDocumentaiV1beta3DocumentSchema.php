<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3DocumentSchema extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  
  public $description;
  
  public $displayName;
  protected $entityTypesType = GoogleCloudDocumentaiV1beta3DocumentSchemaEntityType::class;
  protected $entityTypesDataType = 'array';
  protected $metadataType = GoogleCloudDocumentaiV1beta3DocumentSchemaMetadata::class;
  protected $metadataDataType = '';

  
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
  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
  }
  
  public function setMetadata(GoogleCloudDocumentaiV1beta3DocumentSchemaMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudDocumentaiV1beta3DocumentSchema::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3DocumentSchema');

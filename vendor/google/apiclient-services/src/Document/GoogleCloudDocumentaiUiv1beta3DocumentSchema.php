<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3DocumentSchema extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  
  public $description;
  
  public $displayName;
  
  public $documentPrompt;
  protected $entityTypesType = GoogleCloudDocumentaiUiv1beta3DocumentSchemaEntityType::class;
  protected $entityTypesDataType = 'array';
  protected $metadataType = GoogleCloudDocumentaiUiv1beta3DocumentSchemaMetadata::class;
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
  
  public function setDocumentPrompt($documentPrompt)
  {
    $this->documentPrompt = $documentPrompt;
  }
  
  public function getDocumentPrompt()
  {
    return $this->documentPrompt;
  }
  
  public function setEntityTypes($entityTypes)
  {
    $this->entityTypes = $entityTypes;
  }
  
  public function getEntityTypes()
  {
    return $this->entityTypes;
  }
  
  public function setMetadata(GoogleCloudDocumentaiUiv1beta3DocumentSchemaMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3DocumentSchema::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3DocumentSchema');

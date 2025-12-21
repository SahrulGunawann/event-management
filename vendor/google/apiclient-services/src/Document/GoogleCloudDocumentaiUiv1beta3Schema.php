<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3Schema extends \Google\Collection
{
  protected $collection_key = 'entityTypes';
  
  public $description;
  
  public $displayName;
  protected $entityTypesType = GoogleCloudDocumentaiUiv1beta3SchemaEntityType::class;
  protected $entityTypesDataType = 'array';

  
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
}


class_alias(GoogleCloudDocumentaiUiv1beta3Schema::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3Schema');

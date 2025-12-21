<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1DocumentEntitiesRevision extends \Google\Collection
{
  protected $collection_key = 'entities';
  protected $entitiesType = GoogleCloudDocumentaiV1DocumentEntity::class;
  protected $entitiesDataType = 'array';
  protected $entityValidationOutputType = GoogleCloudDocumentaiV1DocumentEntityValidationOutput::class;
  protected $entityValidationOutputDataType = '';
  
  public $revisionId;

  
  public function setEntities($entities)
  {
    $this->entities = $entities;
  }
  
  public function getEntities()
  {
    return $this->entities;
  }
  
  public function setEntityValidationOutput(GoogleCloudDocumentaiV1DocumentEntityValidationOutput $entityValidationOutput)
  {
    $this->entityValidationOutput = $entityValidationOutput;
  }
  
  public function getEntityValidationOutput()
  {
    return $this->entityValidationOutput;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleCloudDocumentaiV1DocumentEntitiesRevision::class, 'Google_Service_Document_GoogleCloudDocumentaiV1DocumentEntitiesRevision');

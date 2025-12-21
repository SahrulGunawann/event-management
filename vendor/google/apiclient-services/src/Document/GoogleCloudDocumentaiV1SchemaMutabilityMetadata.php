<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1SchemaMutabilityMetadata extends \Google\Collection
{
  protected $collection_key = 'processorVersions';
  
  public $editable;
  
  public $processorVersions;

  
  public function setEditable($editable)
  {
    $this->editable = $editable;
  }
  
  public function getEditable()
  {
    return $this->editable;
  }
  
  public function setProcessorVersions($processorVersions)
  {
    $this->processorVersions = $processorVersions;
  }
  
  public function getProcessorVersions()
  {
    return $this->processorVersions;
  }
}


class_alias(GoogleCloudDocumentaiV1SchemaMutabilityMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiV1SchemaMutabilityMetadata');

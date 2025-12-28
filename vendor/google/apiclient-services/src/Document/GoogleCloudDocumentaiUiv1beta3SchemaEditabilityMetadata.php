<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3SchemaEditabilityMetadata extends \Google\Collection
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


class_alias(GoogleCloudDocumentaiUiv1beta3SchemaEditabilityMetadata::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3SchemaEditabilityMetadata');

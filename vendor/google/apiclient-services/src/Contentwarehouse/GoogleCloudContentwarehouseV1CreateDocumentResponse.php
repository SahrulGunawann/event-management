<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1CreateDocumentResponse extends \Google\Collection
{
  protected $collection_key = 'longRunningOperations';
  protected $documentType = GoogleCloudContentwarehouseV1Document::class;
  protected $documentDataType = '';
  protected $longRunningOperationsType = GoogleLongrunningOperation::class;
  protected $longRunningOperationsDataType = 'array';
  protected $metadataType = GoogleCloudContentwarehouseV1ResponseMetadata::class;
  protected $metadataDataType = '';
  protected $ruleEngineOutputType = GoogleCloudContentwarehouseV1RuleEngineOutput::class;
  protected $ruleEngineOutputDataType = '';

  
  public function setDocument(GoogleCloudContentwarehouseV1Document $document)
  {
    $this->document = $document;
  }
  
  public function getDocument()
  {
    return $this->document;
  }
  
  public function setLongRunningOperations($longRunningOperations)
  {
    $this->longRunningOperations = $longRunningOperations;
  }
  
  public function getLongRunningOperations()
  {
    return $this->longRunningOperations;
  }
  
  public function setMetadata(GoogleCloudContentwarehouseV1ResponseMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRuleEngineOutput(GoogleCloudContentwarehouseV1RuleEngineOutput $ruleEngineOutput)
  {
    $this->ruleEngineOutput = $ruleEngineOutput;
  }
  
  public function getRuleEngineOutput()
  {
    return $this->ruleEngineOutput;
  }
}


class_alias(GoogleCloudContentwarehouseV1CreateDocumentResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1CreateDocumentResponse');

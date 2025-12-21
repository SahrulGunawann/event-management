<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1UpdateDocumentResponse extends \Google\Model
{
  protected $documentType = GoogleCloudContentwarehouseV1Document::class;
  protected $documentDataType = '';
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


class_alias(GoogleCloudContentwarehouseV1UpdateDocumentResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1UpdateDocumentResponse');

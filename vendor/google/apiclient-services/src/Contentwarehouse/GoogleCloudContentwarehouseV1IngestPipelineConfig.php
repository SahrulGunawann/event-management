<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1IngestPipelineConfig extends \Google\Model
{
  
  public $cloudFunction;
  protected $documentAclPolicyType = GoogleIamV1Policy::class;
  protected $documentAclPolicyDataType = '';
  
  public $enableDocumentTextExtraction;
  
  public $folder;

  
  public function setCloudFunction($cloudFunction)
  {
    $this->cloudFunction = $cloudFunction;
  }
  
  public function getCloudFunction()
  {
    return $this->cloudFunction;
  }
  
  public function setDocumentAclPolicy(GoogleIamV1Policy $documentAclPolicy)
  {
    $this->documentAclPolicy = $documentAclPolicy;
  }
  
  public function getDocumentAclPolicy()
  {
    return $this->documentAclPolicy;
  }
  
  public function setEnableDocumentTextExtraction($enableDocumentTextExtraction)
  {
    $this->enableDocumentTextExtraction = $enableDocumentTextExtraction;
  }
  
  public function getEnableDocumentTextExtraction()
  {
    return $this->enableDocumentTextExtraction;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
}


class_alias(GoogleCloudContentwarehouseV1IngestPipelineConfig::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1IngestPipelineConfig');

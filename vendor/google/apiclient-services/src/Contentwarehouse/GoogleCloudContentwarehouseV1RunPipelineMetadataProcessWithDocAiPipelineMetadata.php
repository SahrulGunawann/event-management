<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RunPipelineMetadataProcessWithDocAiPipelineMetadata extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $documents;
  protected $processorInfoType = GoogleCloudContentwarehouseV1ProcessorInfo::class;
  protected $processorInfoDataType = '';

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setProcessorInfo(GoogleCloudContentwarehouseV1ProcessorInfo $processorInfo)
  {
    $this->processorInfo = $processorInfo;
  }
  
  public function getProcessorInfo()
  {
    return $this->processorInfo;
  }
}


class_alias(GoogleCloudContentwarehouseV1RunPipelineMetadataProcessWithDocAiPipelineMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RunPipelineMetadataProcessWithDocAiPipelineMetadata');

<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ProcessWithDocAiPipeline extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $documents;
  
  public $exportFolderPath;
  protected $processorInfoType = GoogleCloudContentwarehouseV1ProcessorInfo::class;
  protected $processorInfoDataType = '';
  
  public $processorResultsFolderPath;

  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setExportFolderPath($exportFolderPath)
  {
    $this->exportFolderPath = $exportFolderPath;
  }
  
  public function getExportFolderPath()
  {
    return $this->exportFolderPath;
  }
  
  public function setProcessorInfo(GoogleCloudContentwarehouseV1ProcessorInfo $processorInfo)
  {
    $this->processorInfo = $processorInfo;
  }
  
  public function getProcessorInfo()
  {
    return $this->processorInfo;
  }
  
  public function setProcessorResultsFolderPath($processorResultsFolderPath)
  {
    $this->processorResultsFolderPath = $processorResultsFolderPath;
  }
  
  public function getProcessorResultsFolderPath()
  {
    return $this->processorResultsFolderPath;
  }
}


class_alias(GoogleCloudContentwarehouseV1ProcessWithDocAiPipeline::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ProcessWithDocAiPipeline');

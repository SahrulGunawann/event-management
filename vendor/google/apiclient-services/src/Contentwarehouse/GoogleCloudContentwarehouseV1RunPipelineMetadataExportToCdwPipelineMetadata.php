<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RunPipelineMetadataExportToCdwPipelineMetadata extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $docAiDataset;
  
  public $documents;
  
  public $outputPath;

  
  public function setDocAiDataset($docAiDataset)
  {
    $this->docAiDataset = $docAiDataset;
  }
  
  public function getDocAiDataset()
  {
    return $this->docAiDataset;
  }
  
  public function setDocuments($documents)
  {
    $this->documents = $documents;
  }
  
  public function getDocuments()
  {
    return $this->documents;
  }
  
  public function setOutputPath($outputPath)
  {
    $this->outputPath = $outputPath;
  }
  
  public function getOutputPath()
  {
    return $this->outputPath;
  }
}


class_alias(GoogleCloudContentwarehouseV1RunPipelineMetadataExportToCdwPipelineMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RunPipelineMetadataExportToCdwPipelineMetadata');

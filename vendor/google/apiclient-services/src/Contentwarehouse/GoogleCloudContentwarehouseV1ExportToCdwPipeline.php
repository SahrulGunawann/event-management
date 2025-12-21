<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1ExportToCdwPipeline extends \Google\Collection
{
  protected $collection_key = 'documents';
  
  public $docAiDataset;
  
  public $documents;
  
  public $exportFolderPath;
  
  public $trainingSplitRatio;

  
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
  
  public function setExportFolderPath($exportFolderPath)
  {
    $this->exportFolderPath = $exportFolderPath;
  }
  
  public function getExportFolderPath()
  {
    return $this->exportFolderPath;
  }
  
  public function setTrainingSplitRatio($trainingSplitRatio)
  {
    $this->trainingSplitRatio = $trainingSplitRatio;
  }
  
  public function getTrainingSplitRatio()
  {
    return $this->trainingSplitRatio;
  }
}


class_alias(GoogleCloudContentwarehouseV1ExportToCdwPipeline::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1ExportToCdwPipeline');

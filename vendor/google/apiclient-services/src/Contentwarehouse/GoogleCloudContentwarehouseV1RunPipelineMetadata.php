<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RunPipelineMetadata extends \Google\Collection
{
  protected $collection_key = 'individualDocumentStatuses';
  protected $exportToCdwPipelineMetadataType = GoogleCloudContentwarehouseV1RunPipelineMetadataExportToCdwPipelineMetadata::class;
  protected $exportToCdwPipelineMetadataDataType = '';
  
  public $failedFileCount;
  protected $gcsIngestPipelineMetadataType = GoogleCloudContentwarehouseV1RunPipelineMetadataGcsIngestPipelineMetadata::class;
  protected $gcsIngestPipelineMetadataDataType = '';
  protected $individualDocumentStatusesType = GoogleCloudContentwarehouseV1RunPipelineMetadataIndividualDocumentStatus::class;
  protected $individualDocumentStatusesDataType = 'array';
  protected $processWithDocAiPipelineMetadataType = GoogleCloudContentwarehouseV1RunPipelineMetadataProcessWithDocAiPipelineMetadata::class;
  protected $processWithDocAiPipelineMetadataDataType = '';
  
  public $totalFileCount;
  protected $userInfoType = GoogleCloudContentwarehouseV1UserInfo::class;
  protected $userInfoDataType = '';

  
  public function setExportToCdwPipelineMetadata(GoogleCloudContentwarehouseV1RunPipelineMetadataExportToCdwPipelineMetadata $exportToCdwPipelineMetadata)
  {
    $this->exportToCdwPipelineMetadata = $exportToCdwPipelineMetadata;
  }
  
  public function getExportToCdwPipelineMetadata()
  {
    return $this->exportToCdwPipelineMetadata;
  }
  
  public function setFailedFileCount($failedFileCount)
  {
    $this->failedFileCount = $failedFileCount;
  }
  
  public function getFailedFileCount()
  {
    return $this->failedFileCount;
  }
  
  public function setGcsIngestPipelineMetadata(GoogleCloudContentwarehouseV1RunPipelineMetadataGcsIngestPipelineMetadata $gcsIngestPipelineMetadata)
  {
    $this->gcsIngestPipelineMetadata = $gcsIngestPipelineMetadata;
  }
  
  public function getGcsIngestPipelineMetadata()
  {
    return $this->gcsIngestPipelineMetadata;
  }
  
  public function setIndividualDocumentStatuses($individualDocumentStatuses)
  {
    $this->individualDocumentStatuses = $individualDocumentStatuses;
  }
  
  public function getIndividualDocumentStatuses()
  {
    return $this->individualDocumentStatuses;
  }
  
  public function setProcessWithDocAiPipelineMetadata(GoogleCloudContentwarehouseV1RunPipelineMetadataProcessWithDocAiPipelineMetadata $processWithDocAiPipelineMetadata)
  {
    $this->processWithDocAiPipelineMetadata = $processWithDocAiPipelineMetadata;
  }
  
  public function getProcessWithDocAiPipelineMetadata()
  {
    return $this->processWithDocAiPipelineMetadata;
  }
  
  public function setTotalFileCount($totalFileCount)
  {
    $this->totalFileCount = $totalFileCount;
  }
  
  public function getTotalFileCount()
  {
    return $this->totalFileCount;
  }
  
  public function setUserInfo(GoogleCloudContentwarehouseV1UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(GoogleCloudContentwarehouseV1RunPipelineMetadata::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RunPipelineMetadata');

<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsMetadataDownloadStats extends \Google\Collection
{
  protected $collection_key = 'fileNames';
  
  public $fileNames;
  
  public $processedObjectCount;
  
  public $successfulDownloadCount;
  
  public $totalFilesWritten;

  
  public function setFileNames($fileNames)
  {
    $this->fileNames = $fileNames;
  }
  
  public function getFileNames()
  {
    return $this->fileNames;
  }
  
  public function setProcessedObjectCount($processedObjectCount)
  {
    $this->processedObjectCount = $processedObjectCount;
  }
  
  public function getProcessedObjectCount()
  {
    return $this->processedObjectCount;
  }
  
  public function setSuccessfulDownloadCount($successfulDownloadCount)
  {
    $this->successfulDownloadCount = $successfulDownloadCount;
  }
  
  public function getSuccessfulDownloadCount()
  {
    return $this->successfulDownloadCount;
  }
  
  public function setTotalFilesWritten($totalFilesWritten)
  {
    $this->totalFilesWritten = $totalFilesWritten;
  }
  
  public function getTotalFilesWritten()
  {
    return $this->totalFilesWritten;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsMetadataDownloadStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsMetadataDownloadStats');

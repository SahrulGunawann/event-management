<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadataIngestConversationsStats extends \Google\Model
{
  
  public $duplicatesSkippedCount;
  
  public $failedIngestCount;
  
  public $processedObjectCount;
  
  public $successfulIngestCount;

  
  public function setDuplicatesSkippedCount($duplicatesSkippedCount)
  {
    $this->duplicatesSkippedCount = $duplicatesSkippedCount;
  }
  
  public function getDuplicatesSkippedCount()
  {
    return $this->duplicatesSkippedCount;
  }
  
  public function setFailedIngestCount($failedIngestCount)
  {
    $this->failedIngestCount = $failedIngestCount;
  }
  
  public function getFailedIngestCount()
  {
    return $this->failedIngestCount;
  }
  
  public function setProcessedObjectCount($processedObjectCount)
  {
    $this->processedObjectCount = $processedObjectCount;
  }
  
  public function getProcessedObjectCount()
  {
    return $this->processedObjectCount;
  }
  
  public function setSuccessfulIngestCount($successfulIngestCount)
  {
    $this->successfulIngestCount = $successfulIngestCount;
  }
  
  public function getSuccessfulIngestCount()
  {
    return $this->successfulIngestCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadataIngestConversationsStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IngestConversationsMetadataIngestConversationsStats');

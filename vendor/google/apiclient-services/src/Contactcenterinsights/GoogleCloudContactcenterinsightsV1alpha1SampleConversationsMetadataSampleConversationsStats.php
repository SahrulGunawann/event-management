<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadataSampleConversationsStats extends \Google\Model
{
  
  public $failedSampleCount;
  
  public $successfulSampleCount;

  
  public function setFailedSampleCount($failedSampleCount)
  {
    $this->failedSampleCount = $failedSampleCount;
  }
  
  public function getFailedSampleCount()
  {
    return $this->failedSampleCount;
  }
  
  public function setSuccessfulSampleCount($successfulSampleCount)
  {
    $this->successfulSampleCount = $successfulSampleCount;
  }
  
  public function getSuccessfulSampleCount()
  {
    return $this->successfulSampleCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadataSampleConversationsStats::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1SampleConversationsMetadataSampleConversationsStats');

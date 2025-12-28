<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1BulkAnalyzeConversationsResponse extends \Google\Model
{
  
  public $failedAnalysisCount;
  
  public $successfulAnalysisCount;

  
  public function setFailedAnalysisCount($failedAnalysisCount)
  {
    $this->failedAnalysisCount = $failedAnalysisCount;
  }
  
  public function getFailedAnalysisCount()
  {
    return $this->failedAnalysisCount;
  }
  
  public function setSuccessfulAnalysisCount($successfulAnalysisCount)
  {
    $this->successfulAnalysisCount = $successfulAnalysisCount;
  }
  
  public function getSuccessfulAnalysisCount()
  {
    return $this->successfulAnalysisCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1BulkAnalyzeConversationsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1BulkAnalyzeConversationsResponse');

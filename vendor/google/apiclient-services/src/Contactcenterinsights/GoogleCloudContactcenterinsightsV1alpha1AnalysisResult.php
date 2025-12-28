<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1AnalysisResult extends \Google\Model
{
  protected $callAnalysisMetadataType = GoogleCloudContactcenterinsightsV1alpha1AnalysisResultCallAnalysisMetadata::class;
  protected $callAnalysisMetadataDataType = '';
  
  public $endTime;

  
  public function setCallAnalysisMetadata(GoogleCloudContactcenterinsightsV1alpha1AnalysisResultCallAnalysisMetadata $callAnalysisMetadata)
  {
    $this->callAnalysisMetadata = $callAnalysisMetadata;
  }
  
  public function getCallAnalysisMetadata()
  {
    return $this->callAnalysisMetadata;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1AnalysisResult::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1AnalysisResult');

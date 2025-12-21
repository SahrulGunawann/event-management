<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainAnalysisResult extends \Google\Model
{
  protected $callAnalysisMetadataType = GoogleCloudContactcenterinsightsV1mainAnalysisResultCallAnalysisMetadata::class;
  protected $callAnalysisMetadataDataType = '';
  
  public $endTime;

  
  public function setCallAnalysisMetadata(GoogleCloudContactcenterinsightsV1mainAnalysisResultCallAnalysisMetadata $callAnalysisMetadata)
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


class_alias(GoogleCloudContactcenterinsightsV1mainAnalysisResult::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainAnalysisResult');

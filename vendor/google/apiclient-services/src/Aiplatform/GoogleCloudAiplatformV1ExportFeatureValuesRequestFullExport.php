<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExportFeatureValuesRequestFullExport extends \Google\Model
{
  
  public $endTime;
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(GoogleCloudAiplatformV1ExportFeatureValuesRequestFullExport::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExportFeatureValuesRequestFullExport');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredictRequestResponseLoggingConfig extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudAiplatformV1BigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  
  public $enabled;
  
  public $samplingRate;

  
  public function setBigqueryDestination(GoogleCloudAiplatformV1BigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  public function setSamplingRate($samplingRate)
  {
    $this->samplingRate = $samplingRate;
  }
  public function getSamplingRate()
  {
    return $this->samplingRate;
  }
}


class_alias(GoogleCloudAiplatformV1PredictRequestResponseLoggingConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredictRequestResponseLoggingConfig');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AddTrialMeasurementRequest extends \Google\Model
{
  protected $measurementType = GoogleCloudAiplatformV1Measurement::class;
  protected $measurementDataType = '';

  
  public function setMeasurement(GoogleCloudAiplatformV1Measurement $measurement)
  {
    $this->measurement = $measurement;
  }
  
  public function getMeasurement()
  {
    return $this->measurement;
  }
}


class_alias(GoogleCloudAiplatformV1AddTrialMeasurementRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AddTrialMeasurementRequest');

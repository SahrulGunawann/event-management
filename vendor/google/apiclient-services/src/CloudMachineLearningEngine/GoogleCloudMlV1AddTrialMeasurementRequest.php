<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1AddTrialMeasurementRequest extends \Google\Model
{
  protected $measurementType = GoogleCloudMlV1Measurement::class;
  protected $measurementDataType = '';

  
  public function setMeasurement(GoogleCloudMlV1Measurement $measurement)
  {
    $this->measurement = $measurement;
  }
  
  public function getMeasurement()
  {
    return $this->measurement;
  }
}


class_alias(GoogleCloudMlV1AddTrialMeasurementRequest::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1AddTrialMeasurementRequest');

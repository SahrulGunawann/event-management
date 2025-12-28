<?php


namespace Google\Service\CloudHealthcare;

class GoogleCloudHealthcareV1DicomStreamConfig extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudHealthcareV1DicomBigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudHealthcareV1DicomBigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
}


class_alias(GoogleCloudHealthcareV1DicomStreamConfig::class, 'Google_Service_CloudHealthcare_GoogleCloudHealthcareV1DicomStreamConfig');

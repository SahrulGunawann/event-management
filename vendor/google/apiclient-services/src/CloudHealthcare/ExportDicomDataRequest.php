<?php


namespace Google\Service\CloudHealthcare;

class ExportDicomDataRequest extends \Google\Model
{
  protected $bigqueryDestinationType = GoogleCloudHealthcareV1DicomBigQueryDestination::class;
  protected $bigqueryDestinationDataType = '';
  protected $gcsDestinationType = GoogleCloudHealthcareV1DicomGcsDestination::class;
  protected $gcsDestinationDataType = '';

  
  public function setBigqueryDestination(GoogleCloudHealthcareV1DicomBigQueryDestination $bigqueryDestination)
  {
    $this->bigqueryDestination = $bigqueryDestination;
  }
  
  public function getBigqueryDestination()
  {
    return $this->bigqueryDestination;
  }
  
  public function setGcsDestination(GoogleCloudHealthcareV1DicomGcsDestination $gcsDestination)
  {
    $this->gcsDestination = $gcsDestination;
  }
  
  public function getGcsDestination()
  {
    return $this->gcsDestination;
  }
}


class_alias(ExportDicomDataRequest::class, 'Google_Service_CloudHealthcare_ExportDicomDataRequest');

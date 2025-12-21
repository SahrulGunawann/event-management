<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestGcsSource extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_CSV = 'CSV';
  
  public const FORMAT_JSON = 'JSON';
  
  public $format;
  
  public $objectUri;

  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setObjectUri($objectUri)
  {
    $this->objectUri = $objectUri;
  }
  
  public function getObjectUri()
  {
    return $this->objectUri;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestGcsSource::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1BulkUploadFeedbackLabelsRequestGcsSource');

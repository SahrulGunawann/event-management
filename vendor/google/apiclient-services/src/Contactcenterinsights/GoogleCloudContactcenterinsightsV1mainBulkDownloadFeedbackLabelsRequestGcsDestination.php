<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestGcsDestination extends \Google\Model
{
  
  public const FORMAT_FORMAT_UNSPECIFIED = 'FORMAT_UNSPECIFIED';
  
  public const FORMAT_CSV = 'CSV';
  
  public const FORMAT_JSON = 'JSON';
  
  public $addWhitespace;
  
  public $alwaysPrintEmptyFields;
  
  public $format;
  
  public $objectUri;
  
  public $recordsPerFileCount;

  
  public function setAddWhitespace($addWhitespace)
  {
    $this->addWhitespace = $addWhitespace;
  }
  
  public function getAddWhitespace()
  {
    return $this->addWhitespace;
  }
  
  public function setAlwaysPrintEmptyFields($alwaysPrintEmptyFields)
  {
    $this->alwaysPrintEmptyFields = $alwaysPrintEmptyFields;
  }
  
  public function getAlwaysPrintEmptyFields()
  {
    return $this->alwaysPrintEmptyFields;
  }
  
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
  
  public function setRecordsPerFileCount($recordsPerFileCount)
  {
    $this->recordsPerFileCount = $recordsPerFileCount;
  }
  
  public function getRecordsPerFileCount()
  {
    return $this->recordsPerFileCount;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestGcsDestination::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainBulkDownloadFeedbackLabelsRequestGcsDestination');

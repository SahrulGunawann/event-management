<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1SummaryEntry extends \Google\Model
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_SEVERITY_ERROR = 'SEVERITY_ERROR';
  
  public const SEVERITY_SEVERITY_WARNING = 'SEVERITY_WARNING';
  
  public const SEVERITY_SEVERITY_INFO = 'SEVERITY_INFO';
  
  public const SEVERITY_SEVERITY_HINT = 'SEVERITY_HINT';
  
  public $count;
  
  public $severity;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
}


class_alias(GoogleCloudApihubV1SummaryEntry::class, 'Google_Service_APIhub_GoogleCloudApihubV1SummaryEntry');

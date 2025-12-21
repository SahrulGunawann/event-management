<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1Issue extends \Google\Collection
{
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_SEVERITY_ERROR = 'SEVERITY_ERROR';
  
  public const SEVERITY_SEVERITY_WARNING = 'SEVERITY_WARNING';
  
  public const SEVERITY_SEVERITY_INFO = 'SEVERITY_INFO';
  
  public const SEVERITY_SEVERITY_HINT = 'SEVERITY_HINT';
  protected $collection_key = 'path';
  
  public $code;
  
  public $message;
  
  public $path;
  protected $rangeType = GoogleCloudApihubV1Range::class;
  protected $rangeDataType = '';
  
  public $severity;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setRange(GoogleCloudApihubV1Range $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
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


class_alias(GoogleCloudApihubV1Issue::class, 'Google_Service_APIhub_GoogleCloudApihubV1Issue');

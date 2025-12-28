<?php


namespace Google\Service\Monitoring;

class ResponseStatusCode extends \Google\Model
{
  
  public const STATUS_CLASS_STATUS_CLASS_UNSPECIFIED = 'STATUS_CLASS_UNSPECIFIED';
  
  public const STATUS_CLASS_STATUS_CLASS_1XX = 'STATUS_CLASS_1XX';
  
  public const STATUS_CLASS_STATUS_CLASS_2XX = 'STATUS_CLASS_2XX';
  
  public const STATUS_CLASS_STATUS_CLASS_3XX = 'STATUS_CLASS_3XX';
  
  public const STATUS_CLASS_STATUS_CLASS_4XX = 'STATUS_CLASS_4XX';
  
  public const STATUS_CLASS_STATUS_CLASS_5XX = 'STATUS_CLASS_5XX';
  
  public const STATUS_CLASS_STATUS_CLASS_ANY = 'STATUS_CLASS_ANY';
  
  public $statusClass;
  
  public $statusValue;

  
  public function setStatusClass($statusClass)
  {
    $this->statusClass = $statusClass;
  }
  
  public function getStatusClass()
  {
    return $this->statusClass;
  }
  
  public function setStatusValue($statusValue)
  {
    $this->statusValue = $statusValue;
  }
  
  public function getStatusValue()
  {
    return $this->statusValue;
  }
}


class_alias(ResponseStatusCode::class, 'Google_Service_Monitoring_ResponseStatusCode');

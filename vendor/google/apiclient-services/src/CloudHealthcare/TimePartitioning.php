<?php


namespace Google\Service\CloudHealthcare;

class TimePartitioning extends \Google\Model
{
  
  public const TYPE_PARTITION_TYPE_UNSPECIFIED = 'PARTITION_TYPE_UNSPECIFIED';
  
  public const TYPE_HOUR = 'HOUR';
  
  public const TYPE_DAY = 'DAY';
  
  public const TYPE_MONTH = 'MONTH';
  
  public const TYPE_YEAR = 'YEAR';
  
  public $expirationMs;
  
  public $type;

  
  public function setExpirationMs($expirationMs)
  {
    $this->expirationMs = $expirationMs;
  }
  
  public function getExpirationMs()
  {
    return $this->expirationMs;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TimePartitioning::class, 'Google_Service_CloudHealthcare_TimePartitioning');

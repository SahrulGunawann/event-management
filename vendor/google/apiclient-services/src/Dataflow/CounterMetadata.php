<?php


namespace Google\Service\Dataflow;

class CounterMetadata extends \Google\Model
{
  
  public const KIND_INVALID = 'INVALID';
  
  public const KIND_SUM = 'SUM';
  
  public const KIND_MAX = 'MAX';
  
  public const KIND_MIN = 'MIN';
  
  public const KIND_MEAN = 'MEAN';
  
  public const KIND_OR = 'OR';
  
  public const KIND_AND = 'AND';
  
  public const KIND_SET = 'SET';
  
  public const KIND_DISTRIBUTION = 'DISTRIBUTION';
  
  public const KIND_LATEST_VALUE = 'LATEST_VALUE';
  
  public const STANDARD_UNITS_BYTES = 'BYTES';
  
  public const STANDARD_UNITS_BYTES_PER_SEC = 'BYTES_PER_SEC';
  
  public const STANDARD_UNITS_MILLISECONDS = 'MILLISECONDS';
  
  public const STANDARD_UNITS_MICROSECONDS = 'MICROSECONDS';
  
  public const STANDARD_UNITS_NANOSECONDS = 'NANOSECONDS';
  
  public const STANDARD_UNITS_TIMESTAMP_MSEC = 'TIMESTAMP_MSEC';
  
  public const STANDARD_UNITS_TIMESTAMP_USEC = 'TIMESTAMP_USEC';
  
  public const STANDARD_UNITS_TIMESTAMP_NSEC = 'TIMESTAMP_NSEC';
  
  public $description;
  
  public $kind;
  
  public $otherUnits;
  
  public $standardUnits;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOtherUnits($otherUnits)
  {
    $this->otherUnits = $otherUnits;
  }
  
  public function getOtherUnits()
  {
    return $this->otherUnits;
  }
  
  public function setStandardUnits($standardUnits)
  {
    $this->standardUnits = $standardUnits;
  }
  
  public function getStandardUnits()
  {
    return $this->standardUnits;
  }
}


class_alias(CounterMetadata::class, 'Google_Service_Dataflow_CounterMetadata');

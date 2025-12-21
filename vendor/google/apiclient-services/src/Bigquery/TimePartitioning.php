<?php


namespace Google\Service\Bigquery;

class TimePartitioning extends \Google\Model
{
  
  public $expirationMs;
  
  public $field;
  
  public $requirePartitionFilter;
  
  public $type;

  
  public function setExpirationMs($expirationMs)
  {
    $this->expirationMs = $expirationMs;
  }
  
  public function getExpirationMs()
  {
    return $this->expirationMs;
  }
  
  public function setField($field)
  {
    $this->field = $field;
  }
  
  public function getField()
  {
    return $this->field;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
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


class_alias(TimePartitioning::class, 'Google_Service_Bigquery_TimePartitioning');

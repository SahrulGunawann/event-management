<?php


namespace Google\Service\Bigquery;

class HivePartitioningOptions extends \Google\Collection
{
  protected $collection_key = 'fields';
  
  public $fields;
  
  public $mode;
  
  public $requirePartitionFilter;
  
  public $sourceUriPrefix;

  
  public function setFields($fields)
  {
    $this->fields = $fields;
  }
  
  public function getFields()
  {
    return $this->fields;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setRequirePartitionFilter($requirePartitionFilter)
  {
    $this->requirePartitionFilter = $requirePartitionFilter;
  }
  
  public function getRequirePartitionFilter()
  {
    return $this->requirePartitionFilter;
  }
  
  public function setSourceUriPrefix($sourceUriPrefix)
  {
    $this->sourceUriPrefix = $sourceUriPrefix;
  }
  
  public function getSourceUriPrefix()
  {
    return $this->sourceUriPrefix;
  }
}


class_alias(HivePartitioningOptions::class, 'Google_Service_Bigquery_HivePartitioningOptions');

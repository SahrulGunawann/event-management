<?php


namespace Google\Service\Logging;

class BigQueryOptions extends \Google\Model
{
  
  public $usePartitionedTables;
  
  public $usesTimestampColumnPartitioning;

  
  public function setUsePartitionedTables($usePartitionedTables)
  {
    $this->usePartitionedTables = $usePartitionedTables;
  }
  
  public function getUsePartitionedTables()
  {
    return $this->usePartitionedTables;
  }
  
  public function setUsesTimestampColumnPartitioning($usesTimestampColumnPartitioning)
  {
    $this->usesTimestampColumnPartitioning = $usesTimestampColumnPartitioning;
  }
  
  public function getUsesTimestampColumnPartitioning()
  {
    return $this->usesTimestampColumnPartitioning;
  }
}


class_alias(BigQueryOptions::class, 'Google_Service_Logging_BigQueryOptions');

<?php


namespace Google\Service\Spanner;

class TransactionOptions extends \Google\Model
{
  
  public const ISOLATION_LEVEL_ISOLATION_LEVEL_UNSPECIFIED = 'ISOLATION_LEVEL_UNSPECIFIED';
  
  public const ISOLATION_LEVEL_SERIALIZABLE = 'SERIALIZABLE';
  
  public const ISOLATION_LEVEL_REPEATABLE_READ = 'REPEATABLE_READ';
  
  public $excludeTxnFromChangeStreams;
  
  public $isolationLevel;
  protected $partitionedDmlType = PartitionedDml::class;
  protected $partitionedDmlDataType = '';
  protected $readOnlyType = SpannerReadOnly::class;
  protected $readOnlyDataType = '';
  protected $readWriteType = ReadWrite::class;
  protected $readWriteDataType = '';

  
  public function setExcludeTxnFromChangeStreams($excludeTxnFromChangeStreams)
  {
    $this->excludeTxnFromChangeStreams = $excludeTxnFromChangeStreams;
  }
  
  public function getExcludeTxnFromChangeStreams()
  {
    return $this->excludeTxnFromChangeStreams;
  }
  
  public function setIsolationLevel($isolationLevel)
  {
    $this->isolationLevel = $isolationLevel;
  }
  
  public function getIsolationLevel()
  {
    return $this->isolationLevel;
  }
  
  public function setPartitionedDml(PartitionedDml $partitionedDml)
  {
    $this->partitionedDml = $partitionedDml;
  }
  
  public function getPartitionedDml()
  {
    return $this->partitionedDml;
  }
  
  public function setReadOnly(SpannerReadOnly $readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setReadWrite(ReadWrite $readWrite)
  {
    $this->readWrite = $readWrite;
  }
  
  public function getReadWrite()
  {
    return $this->readWrite;
  }
}


class_alias(TransactionOptions::class, 'Google_Service_Spanner_TransactionOptions');

<?php


namespace Google\Service\Bigquery;

class JobConfigurationTableCopy extends \Google\Collection
{
  
  public const OPERATION_TYPE_OPERATION_TYPE_UNSPECIFIED = 'OPERATION_TYPE_UNSPECIFIED';
  
  public const OPERATION_TYPE_COPY = 'COPY';
  
  public const OPERATION_TYPE_SNAPSHOT = 'SNAPSHOT';
  
  public const OPERATION_TYPE_RESTORE = 'RESTORE';
  
  public const OPERATION_TYPE_CLONE = 'CLONE';
  protected $collection_key = 'sourceTables';
  
  public $createDisposition;
  protected $destinationEncryptionConfigurationType = EncryptionConfiguration::class;
  protected $destinationEncryptionConfigurationDataType = '';
  
  public $destinationExpirationTime;
  protected $destinationTableType = TableReference::class;
  protected $destinationTableDataType = '';
  
  public $operationType;
  protected $sourceTableType = TableReference::class;
  protected $sourceTableDataType = '';
  protected $sourceTablesType = TableReference::class;
  protected $sourceTablesDataType = 'array';
  
  public $writeDisposition;

  
  public function setCreateDisposition($createDisposition)
  {
    $this->createDisposition = $createDisposition;
  }
  
  public function getCreateDisposition()
  {
    return $this->createDisposition;
  }
  
  public function setDestinationEncryptionConfiguration(EncryptionConfiguration $destinationEncryptionConfiguration)
  {
    $this->destinationEncryptionConfiguration = $destinationEncryptionConfiguration;
  }
  
  public function getDestinationEncryptionConfiguration()
  {
    return $this->destinationEncryptionConfiguration;
  }
  
  public function setDestinationExpirationTime($destinationExpirationTime)
  {
    $this->destinationExpirationTime = $destinationExpirationTime;
  }
  
  public function getDestinationExpirationTime()
  {
    return $this->destinationExpirationTime;
  }
  
  public function setDestinationTable(TableReference $destinationTable)
  {
    $this->destinationTable = $destinationTable;
  }
  
  public function getDestinationTable()
  {
    return $this->destinationTable;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setSourceTable(TableReference $sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
  
  public function setSourceTables($sourceTables)
  {
    $this->sourceTables = $sourceTables;
  }
  
  public function getSourceTables()
  {
    return $this->sourceTables;
  }
  
  public function setWriteDisposition($writeDisposition)
  {
    $this->writeDisposition = $writeDisposition;
  }
  
  public function getWriteDisposition()
  {
    return $this->writeDisposition;
  }
}


class_alias(JobConfigurationTableCopy::class, 'Google_Service_Bigquery_JobConfigurationTableCopy');

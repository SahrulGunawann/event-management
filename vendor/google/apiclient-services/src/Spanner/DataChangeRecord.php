<?php


namespace Google\Service\Spanner;

class DataChangeRecord extends \Google\Collection
{
  
  public const MOD_TYPE_MOD_TYPE_UNSPECIFIED = 'MOD_TYPE_UNSPECIFIED';
  
  public const MOD_TYPE_INSERT = 'INSERT';
  
  public const MOD_TYPE_UPDATE = 'UPDATE';
  
  public const MOD_TYPE_DELETE = 'DELETE';
  
  public const VALUE_CAPTURE_TYPE_VALUE_CAPTURE_TYPE_UNSPECIFIED = 'VALUE_CAPTURE_TYPE_UNSPECIFIED';
  
  public const VALUE_CAPTURE_TYPE_OLD_AND_NEW_VALUES = 'OLD_AND_NEW_VALUES';
  
  public const VALUE_CAPTURE_TYPE_NEW_VALUES = 'NEW_VALUES';
  
  public const VALUE_CAPTURE_TYPE_NEW_ROW = 'NEW_ROW';
  
  public const VALUE_CAPTURE_TYPE_NEW_ROW_AND_OLD_VALUES = 'NEW_ROW_AND_OLD_VALUES';
  protected $collection_key = 'mods';
  protected $columnMetadataType = ColumnMetadata::class;
  protected $columnMetadataDataType = 'array';
  
  public $commitTimestamp;
  
  public $isLastRecordInTransactionInPartition;
  
  public $isSystemTransaction;
  
  public $modType;
  protected $modsType = Mod::class;
  protected $modsDataType = 'array';
  
  public $numberOfPartitionsInTransaction;
  
  public $numberOfRecordsInTransaction;
  
  public $recordSequence;
  
  public $serverTransactionId;
  
  public $table;
  
  public $transactionTag;
  
  public $valueCaptureType;

  
  public function setColumnMetadata($columnMetadata)
  {
    $this->columnMetadata = $columnMetadata;
  }
  
  public function getColumnMetadata()
  {
    return $this->columnMetadata;
  }
  
  public function setCommitTimestamp($commitTimestamp)
  {
    $this->commitTimestamp = $commitTimestamp;
  }
  
  public function getCommitTimestamp()
  {
    return $this->commitTimestamp;
  }
  
  public function setIsLastRecordInTransactionInPartition($isLastRecordInTransactionInPartition)
  {
    $this->isLastRecordInTransactionInPartition = $isLastRecordInTransactionInPartition;
  }
  
  public function getIsLastRecordInTransactionInPartition()
  {
    return $this->isLastRecordInTransactionInPartition;
  }
  
  public function setIsSystemTransaction($isSystemTransaction)
  {
    $this->isSystemTransaction = $isSystemTransaction;
  }
  
  public function getIsSystemTransaction()
  {
    return $this->isSystemTransaction;
  }
  
  public function setModType($modType)
  {
    $this->modType = $modType;
  }
  
  public function getModType()
  {
    return $this->modType;
  }
  
  public function setMods($mods)
  {
    $this->mods = $mods;
  }
  
  public function getMods()
  {
    return $this->mods;
  }
  
  public function setNumberOfPartitionsInTransaction($numberOfPartitionsInTransaction)
  {
    $this->numberOfPartitionsInTransaction = $numberOfPartitionsInTransaction;
  }
  
  public function getNumberOfPartitionsInTransaction()
  {
    return $this->numberOfPartitionsInTransaction;
  }
  
  public function setNumberOfRecordsInTransaction($numberOfRecordsInTransaction)
  {
    $this->numberOfRecordsInTransaction = $numberOfRecordsInTransaction;
  }
  
  public function getNumberOfRecordsInTransaction()
  {
    return $this->numberOfRecordsInTransaction;
  }
  
  public function setRecordSequence($recordSequence)
  {
    $this->recordSequence = $recordSequence;
  }
  
  public function getRecordSequence()
  {
    return $this->recordSequence;
  }
  
  public function setServerTransactionId($serverTransactionId)
  {
    $this->serverTransactionId = $serverTransactionId;
  }
  
  public function getServerTransactionId()
  {
    return $this->serverTransactionId;
  }
  
  public function setTable($table)
  {
    $this->table = $table;
  }
  
  public function getTable()
  {
    return $this->table;
  }
  
  public function setTransactionTag($transactionTag)
  {
    $this->transactionTag = $transactionTag;
  }
  
  public function getTransactionTag()
  {
    return $this->transactionTag;
  }
  
  public function setValueCaptureType($valueCaptureType)
  {
    $this->valueCaptureType = $valueCaptureType;
  }
  
  public function getValueCaptureType()
  {
    return $this->valueCaptureType;
  }
}


class_alias(DataChangeRecord::class, 'Google_Service_Spanner_DataChangeRecord');

<?php


namespace Google\Service\Spanner;

class ChangeStreamRecord extends \Google\Model
{
  protected $dataChangeRecordType = DataChangeRecord::class;
  protected $dataChangeRecordDataType = '';
  protected $heartbeatRecordType = HeartbeatRecord::class;
  protected $heartbeatRecordDataType = '';
  protected $partitionEndRecordType = PartitionEndRecord::class;
  protected $partitionEndRecordDataType = '';
  protected $partitionEventRecordType = PartitionEventRecord::class;
  protected $partitionEventRecordDataType = '';
  protected $partitionStartRecordType = PartitionStartRecord::class;
  protected $partitionStartRecordDataType = '';

  
  public function setDataChangeRecord(DataChangeRecord $dataChangeRecord)
  {
    $this->dataChangeRecord = $dataChangeRecord;
  }
  
  public function getDataChangeRecord()
  {
    return $this->dataChangeRecord;
  }
  
  public function setHeartbeatRecord(HeartbeatRecord $heartbeatRecord)
  {
    $this->heartbeatRecord = $heartbeatRecord;
  }
  
  public function getHeartbeatRecord()
  {
    return $this->heartbeatRecord;
  }
  
  public function setPartitionEndRecord(PartitionEndRecord $partitionEndRecord)
  {
    $this->partitionEndRecord = $partitionEndRecord;
  }
  
  public function getPartitionEndRecord()
  {
    return $this->partitionEndRecord;
  }
  
  public function setPartitionEventRecord(PartitionEventRecord $partitionEventRecord)
  {
    $this->partitionEventRecord = $partitionEventRecord;
  }
  
  public function getPartitionEventRecord()
  {
    return $this->partitionEventRecord;
  }
  
  public function setPartitionStartRecord(PartitionStartRecord $partitionStartRecord)
  {
    $this->partitionStartRecord = $partitionStartRecord;
  }
  
  public function getPartitionStartRecord()
  {
    return $this->partitionStartRecord;
  }
}


class_alias(ChangeStreamRecord::class, 'Google_Service_Spanner_ChangeStreamRecord');

<?php


namespace Google\Service\Datastream;

class MysqlSourceConfig extends \Google\Model
{
  protected $binaryLogPositionType = BinaryLogPosition::class;
  protected $binaryLogPositionDataType = '';
  protected $excludeObjectsType = MysqlRdbms::class;
  protected $excludeObjectsDataType = '';
  protected $gtidType = Gtid::class;
  protected $gtidDataType = '';
  protected $includeObjectsType = MysqlRdbms::class;
  protected $includeObjectsDataType = '';
  
  public $maxConcurrentBackfillTasks;
  
  public $maxConcurrentCdcTasks;

  
  public function setBinaryLogPosition(BinaryLogPosition $binaryLogPosition)
  {
    $this->binaryLogPosition = $binaryLogPosition;
  }
  
  public function getBinaryLogPosition()
  {
    return $this->binaryLogPosition;
  }
  
  public function setExcludeObjects(MysqlRdbms $excludeObjects)
  {
    $this->excludeObjects = $excludeObjects;
  }
  
  public function getExcludeObjects()
  {
    return $this->excludeObjects;
  }
  
  public function setGtid(Gtid $gtid)
  {
    $this->gtid = $gtid;
  }
  
  public function getGtid()
  {
    return $this->gtid;
  }
  
  public function setIncludeObjects(MysqlRdbms $includeObjects)
  {
    $this->includeObjects = $includeObjects;
  }
  
  public function getIncludeObjects()
  {
    return $this->includeObjects;
  }
  
  public function setMaxConcurrentBackfillTasks($maxConcurrentBackfillTasks)
  {
    $this->maxConcurrentBackfillTasks = $maxConcurrentBackfillTasks;
  }
  
  public function getMaxConcurrentBackfillTasks()
  {
    return $this->maxConcurrentBackfillTasks;
  }
  
  public function setMaxConcurrentCdcTasks($maxConcurrentCdcTasks)
  {
    $this->maxConcurrentCdcTasks = $maxConcurrentCdcTasks;
  }
  
  public function getMaxConcurrentCdcTasks()
  {
    return $this->maxConcurrentCdcTasks;
  }
}


class_alias(MysqlSourceConfig::class, 'Google_Service_Datastream_MysqlSourceConfig');

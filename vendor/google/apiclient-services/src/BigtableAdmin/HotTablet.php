<?php


namespace Google\Service\BigtableAdmin;

class HotTablet extends \Google\Model
{
  
  public $endKey;
  
  public $endTime;
  
  public $name;
  
  public $nodeCpuUsagePercent;
  
  public $startKey;
  
  public $startTime;
  
  public $tableName;

  
  public function setEndKey($endKey)
  {
    $this->endKey = $endKey;
  }
  
  public function getEndKey()
  {
    return $this->endKey;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeCpuUsagePercent($nodeCpuUsagePercent)
  {
    $this->nodeCpuUsagePercent = $nodeCpuUsagePercent;
  }
  
  public function getNodeCpuUsagePercent()
  {
    return $this->nodeCpuUsagePercent;
  }
  
  public function setStartKey($startKey)
  {
    $this->startKey = $startKey;
  }
  
  public function getStartKey()
  {
    return $this->startKey;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTableName($tableName)
  {
    $this->tableName = $tableName;
  }
  
  public function getTableName()
  {
    return $this->tableName;
  }
}


class_alias(HotTablet::class, 'Google_Service_BigtableAdmin_HotTablet');

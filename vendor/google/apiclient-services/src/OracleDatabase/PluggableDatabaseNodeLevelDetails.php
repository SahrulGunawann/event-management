<?php


namespace Google\Service\OracleDatabase;

class PluggableDatabaseNodeLevelDetails extends \Google\Model
{
  
  public const OPEN_MODE_PLUGGABLE_DATABASE_OPEN_MODE_UNSPECIFIED = 'PLUGGABLE_DATABASE_OPEN_MODE_UNSPECIFIED';
  
  public const OPEN_MODE_READ_ONLY = 'READ_ONLY';
  
  public const OPEN_MODE_READ_WRITE = 'READ_WRITE';
  
  public const OPEN_MODE_MOUNTED = 'MOUNTED';
  
  public const OPEN_MODE_MIGRATE = 'MIGRATE';
  
  public $nodeName;
  
  public $openMode;
  
  public $pluggableDatabaseId;

  
  public function setNodeName($nodeName)
  {
    $this->nodeName = $nodeName;
  }
  
  public function getNodeName()
  {
    return $this->nodeName;
  }
  
  public function setOpenMode($openMode)
  {
    $this->openMode = $openMode;
  }
  
  public function getOpenMode()
  {
    return $this->openMode;
  }
  
  public function setPluggableDatabaseId($pluggableDatabaseId)
  {
    $this->pluggableDatabaseId = $pluggableDatabaseId;
  }
  
  public function getPluggableDatabaseId()
  {
    return $this->pluggableDatabaseId;
  }
}


class_alias(PluggableDatabaseNodeLevelDetails::class, 'Google_Service_OracleDatabase_PluggableDatabaseNodeLevelDetails');

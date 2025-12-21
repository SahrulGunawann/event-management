<?php


namespace Google\Service\Spanner;

class BackupInstancePartition extends \Google\Model
{
  
  public $instancePartition;

  
  public function setInstancePartition($instancePartition)
  {
    $this->instancePartition = $instancePartition;
  }
  
  public function getInstancePartition()
  {
    return $this->instancePartition;
  }
}


class_alias(BackupInstancePartition::class, 'Google_Service_Spanner_BackupInstancePartition');

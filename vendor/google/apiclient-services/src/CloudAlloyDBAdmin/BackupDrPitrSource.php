<?php


namespace Google\Service\CloudAlloyDBAdmin;

class BackupDrPitrSource extends \Google\Model
{
  
  public $dataSource;
  
  public $pointInTime;

  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setPointInTime($pointInTime)
  {
    $this->pointInTime = $pointInTime;
  }
  
  public function getPointInTime()
  {
    return $this->pointInTime;
  }
}


class_alias(BackupDrPitrSource::class, 'Google_Service_CloudAlloyDBAdmin_BackupDrPitrSource');

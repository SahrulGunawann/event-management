<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ContinuousBackupSource extends \Google\Model
{
  
  public $cluster;
  
  public $pointInTime;

  
  public function setCluster($cluster)
  {
    $this->cluster = $cluster;
  }
  
  public function getCluster()
  {
    return $this->cluster;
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


class_alias(ContinuousBackupSource::class, 'Google_Service_CloudAlloyDBAdmin_ContinuousBackupSource');

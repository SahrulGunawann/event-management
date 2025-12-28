<?php


namespace Google\Service\AIPlatformNotebooks;

class Snapshot extends \Google\Model
{
  
  public $projectId;
  
  public $snapshotId;

  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSnapshotId($snapshotId)
  {
    $this->snapshotId = $snapshotId;
  }
  
  public function getSnapshotId()
  {
    return $this->snapshotId;
  }
}


class_alias(Snapshot::class, 'Google_Service_AIPlatformNotebooks_Snapshot');

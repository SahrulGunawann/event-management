<?php


namespace Google\Service\CloudComposer;

class SaveSnapshotResponse extends \Google\Model
{
  
  public $snapshotPath;

  
  public function setSnapshotPath($snapshotPath)
  {
    $this->snapshotPath = $snapshotPath;
  }
  
  public function getSnapshotPath()
  {
    return $this->snapshotPath;
  }
}


class_alias(SaveSnapshotResponse::class, 'Google_Service_CloudComposer_SaveSnapshotResponse');

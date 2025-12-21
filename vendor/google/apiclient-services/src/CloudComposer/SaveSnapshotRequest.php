<?php


namespace Google\Service\CloudComposer;

class SaveSnapshotRequest extends \Google\Model
{
  
  public $snapshotLocation;

  
  public function setSnapshotLocation($snapshotLocation)
  {
    $this->snapshotLocation = $snapshotLocation;
  }
  
  public function getSnapshotLocation()
  {
    return $this->snapshotLocation;
  }
}


class_alias(SaveSnapshotRequest::class, 'Google_Service_CloudComposer_SaveSnapshotRequest');

<?php


namespace Google\Service\Dataflow;

class StreamingApplianceSnapshotConfig extends \Google\Model
{
  
  public $importStateEndpoint;
  
  public $snapshotId;

  
  public function setImportStateEndpoint($importStateEndpoint)
  {
    $this->importStateEndpoint = $importStateEndpoint;
  }
  
  public function getImportStateEndpoint()
  {
    return $this->importStateEndpoint;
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


class_alias(StreamingApplianceSnapshotConfig::class, 'Google_Service_Dataflow_StreamingApplianceSnapshotConfig');

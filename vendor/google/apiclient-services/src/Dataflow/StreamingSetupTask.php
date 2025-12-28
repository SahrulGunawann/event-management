<?php


namespace Google\Service\Dataflow;

class StreamingSetupTask extends \Google\Model
{
  
  public $drain;
  
  public $receiveWorkPort;
  protected $snapshotConfigType = StreamingApplianceSnapshotConfig::class;
  protected $snapshotConfigDataType = '';
  protected $streamingComputationTopologyType = TopologyConfig::class;
  protected $streamingComputationTopologyDataType = '';
  
  public $workerHarnessPort;

  
  public function setDrain($drain)
  {
    $this->drain = $drain;
  }
  
  public function getDrain()
  {
    return $this->drain;
  }
  
  public function setReceiveWorkPort($receiveWorkPort)
  {
    $this->receiveWorkPort = $receiveWorkPort;
  }
  
  public function getReceiveWorkPort()
  {
    return $this->receiveWorkPort;
  }
  
  public function setSnapshotConfig(StreamingApplianceSnapshotConfig $snapshotConfig)
  {
    $this->snapshotConfig = $snapshotConfig;
  }
  
  public function getSnapshotConfig()
  {
    return $this->snapshotConfig;
  }
  
  public function setStreamingComputationTopology(TopologyConfig $streamingComputationTopology)
  {
    $this->streamingComputationTopology = $streamingComputationTopology;
  }
  
  public function getStreamingComputationTopology()
  {
    return $this->streamingComputationTopology;
  }
  
  public function setWorkerHarnessPort($workerHarnessPort)
  {
    $this->workerHarnessPort = $workerHarnessPort;
  }
  
  public function getWorkerHarnessPort()
  {
    return $this->workerHarnessPort;
  }
}


class_alias(StreamingSetupTask::class, 'Google_Service_Dataflow_StreamingSetupTask');

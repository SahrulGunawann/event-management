<?php


namespace Google\Service\NetworkManagement;

class SingleEdgeResponse extends \Google\Model
{
  
  public const RESULT_PROBING_RESULT_UNSPECIFIED = 'PROBING_RESULT_UNSPECIFIED';
  
  public const RESULT_REACHABLE = 'REACHABLE';
  
  public const RESULT_UNREACHABLE = 'UNREACHABLE';
  
  public const RESULT_REACHABILITY_INCONSISTENT = 'REACHABILITY_INCONSISTENT';
  
  public const RESULT_UNDETERMINED = 'UNDETERMINED';
  protected $destinationEgressLocationType = EdgeLocation::class;
  protected $destinationEgressLocationDataType = '';
  
  public $destinationRouter;
  protected $probingLatencyType = LatencyDistribution::class;
  protected $probingLatencyDataType = '';
  
  public $result;
  
  public $sentProbeCount;
  
  public $successfulProbeCount;

  
  public function setDestinationEgressLocation(EdgeLocation $destinationEgressLocation)
  {
    $this->destinationEgressLocation = $destinationEgressLocation;
  }
  
  public function getDestinationEgressLocation()
  {
    return $this->destinationEgressLocation;
  }
  
  public function setDestinationRouter($destinationRouter)
  {
    $this->destinationRouter = $destinationRouter;
  }
  
  public function getDestinationRouter()
  {
    return $this->destinationRouter;
  }
  
  public function setProbingLatency(LatencyDistribution $probingLatency)
  {
    $this->probingLatency = $probingLatency;
  }
  
  public function getProbingLatency()
  {
    return $this->probingLatency;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setSentProbeCount($sentProbeCount)
  {
    $this->sentProbeCount = $sentProbeCount;
  }
  
  public function getSentProbeCount()
  {
    return $this->sentProbeCount;
  }
  
  public function setSuccessfulProbeCount($successfulProbeCount)
  {
    $this->successfulProbeCount = $successfulProbeCount;
  }
  
  public function getSuccessfulProbeCount()
  {
    return $this->successfulProbeCount;
  }
}


class_alias(SingleEdgeResponse::class, 'Google_Service_NetworkManagement_SingleEdgeResponse');

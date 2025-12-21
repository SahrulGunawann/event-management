<?php


namespace Google\Service\NetworkManagement;

class ProbingDetails extends \Google\Collection
{
  
  public const ABORT_CAUSE_PROBING_ABORT_CAUSE_UNSPECIFIED = 'PROBING_ABORT_CAUSE_UNSPECIFIED';
  
  public const ABORT_CAUSE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const ABORT_CAUSE_NO_SOURCE_LOCATION = 'NO_SOURCE_LOCATION';
  
  public const RESULT_PROBING_RESULT_UNSPECIFIED = 'PROBING_RESULT_UNSPECIFIED';
  
  public const RESULT_REACHABLE = 'REACHABLE';
  
  public const RESULT_UNREACHABLE = 'UNREACHABLE';
  
  public const RESULT_REACHABILITY_INCONSISTENT = 'REACHABILITY_INCONSISTENT';
  
  public const RESULT_UNDETERMINED = 'UNDETERMINED';
  protected $collection_key = 'edgeResponses';
  
  public $abortCause;
  protected $destinationEgressLocationType = EdgeLocation::class;
  protected $destinationEgressLocationDataType = '';
  protected $edgeResponsesType = SingleEdgeResponse::class;
  protected $edgeResponsesDataType = 'array';
  protected $endpointInfoType = EndpointInfo::class;
  protected $endpointInfoDataType = '';
  protected $errorType = Status::class;
  protected $errorDataType = '';
  
  public $probedAllDevices;
  protected $probingLatencyType = LatencyDistribution::class;
  protected $probingLatencyDataType = '';
  
  public $result;
  
  public $sentProbeCount;
  
  public $successfulProbeCount;
  
  public $verifyTime;

  
  public function setAbortCause($abortCause)
  {
    $this->abortCause = $abortCause;
  }
  
  public function getAbortCause()
  {
    return $this->abortCause;
  }
  
  public function setDestinationEgressLocation(EdgeLocation $destinationEgressLocation)
  {
    $this->destinationEgressLocation = $destinationEgressLocation;
  }
  
  public function getDestinationEgressLocation()
  {
    return $this->destinationEgressLocation;
  }
  
  public function setEdgeResponses($edgeResponses)
  {
    $this->edgeResponses = $edgeResponses;
  }
  
  public function getEdgeResponses()
  {
    return $this->edgeResponses;
  }
  
  public function setEndpointInfo(EndpointInfo $endpointInfo)
  {
    $this->endpointInfo = $endpointInfo;
  }
  
  public function getEndpointInfo()
  {
    return $this->endpointInfo;
  }
  
  public function setError(Status $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setProbedAllDevices($probedAllDevices)
  {
    $this->probedAllDevices = $probedAllDevices;
  }
  
  public function getProbedAllDevices()
  {
    return $this->probedAllDevices;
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
  
  public function setVerifyTime($verifyTime)
  {
    $this->verifyTime = $verifyTime;
  }
  
  public function getVerifyTime()
  {
    return $this->verifyTime;
  }
}


class_alias(ProbingDetails::class, 'Google_Service_NetworkManagement_ProbingDetails');

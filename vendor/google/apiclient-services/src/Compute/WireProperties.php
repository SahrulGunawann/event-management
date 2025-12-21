<?php


namespace Google\Service\Compute;

class WireProperties extends \Google\Model
{
  
  public const BANDWIDTH_ALLOCATION_ALLOCATE_PER_WIRE = 'ALLOCATE_PER_WIRE';
  
  public const BANDWIDTH_ALLOCATION_SHARED_WITH_WIRE_GROUP = 'SHARED_WITH_WIRE_GROUP';
  
  public const FAULT_RESPONSE_DISABLE_PORT = 'DISABLE_PORT';
  
  public const FAULT_RESPONSE_NONE = 'NONE';
  
  public $bandwidthAllocation;
  
  public $bandwidthUnmetered;
  
  public $faultResponse;

  
  public function setBandwidthAllocation($bandwidthAllocation)
  {
    $this->bandwidthAllocation = $bandwidthAllocation;
  }
  
  public function getBandwidthAllocation()
  {
    return $this->bandwidthAllocation;
  }
  
  public function setBandwidthUnmetered($bandwidthUnmetered)
  {
    $this->bandwidthUnmetered = $bandwidthUnmetered;
  }
  
  public function getBandwidthUnmetered()
  {
    return $this->bandwidthUnmetered;
  }
  
  public function setFaultResponse($faultResponse)
  {
    $this->faultResponse = $faultResponse;
  }
  
  public function getFaultResponse()
  {
    return $this->faultResponse;
  }
}


class_alias(WireProperties::class, 'Google_Service_Compute_WireProperties');

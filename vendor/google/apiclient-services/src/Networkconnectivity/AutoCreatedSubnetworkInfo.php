<?php


namespace Google\Service\Networkconnectivity;

class AutoCreatedSubnetworkInfo extends \Google\Model
{
  
  public $internalRange;
  
  public $internalRangeRef;
  
  public $subnetwork;
  
  public $subnetworkRef;

  
  public function setInternalRange($internalRange)
  {
    $this->internalRange = $internalRange;
  }
  
  public function getInternalRange()
  {
    return $this->internalRange;
  }
  
  public function setInternalRangeRef($internalRangeRef)
  {
    $this->internalRangeRef = $internalRangeRef;
  }
  
  public function getInternalRangeRef()
  {
    return $this->internalRangeRef;
  }
  
  public function setSubnetwork($subnetwork)
  {
    $this->subnetwork = $subnetwork;
  }
  
  public function getSubnetwork()
  {
    return $this->subnetwork;
  }
  
  public function setSubnetworkRef($subnetworkRef)
  {
    $this->subnetworkRef = $subnetworkRef;
  }
  
  public function getSubnetworkRef()
  {
    return $this->subnetworkRef;
  }
}


class_alias(AutoCreatedSubnetworkInfo::class, 'Google_Service_Networkconnectivity_AutoCreatedSubnetworkInfo');

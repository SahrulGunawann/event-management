<?php


namespace Google\Service\ServiceControl;

class RequestMetadata extends \Google\Model
{
  
  public $callerIp;
  
  public $callerNetwork;
  
  public $callerSuppliedUserAgent;
  protected $destinationAttributesType = Peer::class;
  protected $destinationAttributesDataType = '';
  protected $requestAttributesType = Request::class;
  protected $requestAttributesDataType = '';

  
  public function setCallerIp($callerIp)
  {
    $this->callerIp = $callerIp;
  }
  
  public function getCallerIp()
  {
    return $this->callerIp;
  }
  
  public function setCallerNetwork($callerNetwork)
  {
    $this->callerNetwork = $callerNetwork;
  }
  
  public function getCallerNetwork()
  {
    return $this->callerNetwork;
  }
  
  public function setCallerSuppliedUserAgent($callerSuppliedUserAgent)
  {
    $this->callerSuppliedUserAgent = $callerSuppliedUserAgent;
  }
  
  public function getCallerSuppliedUserAgent()
  {
    return $this->callerSuppliedUserAgent;
  }
  
  public function setDestinationAttributes(Peer $destinationAttributes)
  {
    $this->destinationAttributes = $destinationAttributes;
  }
  
  public function getDestinationAttributes()
  {
    return $this->destinationAttributes;
  }
  
  public function setRequestAttributes(Request $requestAttributes)
  {
    $this->requestAttributes = $requestAttributes;
  }
  
  public function getRequestAttributes()
  {
    return $this->requestAttributes;
  }
}


class_alias(RequestMetadata::class, 'Google_Service_ServiceControl_RequestMetadata');

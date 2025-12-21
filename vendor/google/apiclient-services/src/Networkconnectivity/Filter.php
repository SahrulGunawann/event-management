<?php


namespace Google\Service\Networkconnectivity;

class Filter extends \Google\Model
{
  
  public const PROTOCOL_VERSION_PROTOCOL_VERSION_UNSPECIFIED = 'PROTOCOL_VERSION_UNSPECIFIED';
  
  public const PROTOCOL_VERSION_IPV4 = 'IPV4';
  
  public const PROTOCOL_VERSION_IPV6 = 'IPV6';
  
  public $destRange;
  
  public $ipProtocol;
  
  public $protocolVersion;
  
  public $srcRange;

  
  public function setDestRange($destRange)
  {
    $this->destRange = $destRange;
  }
  
  public function getDestRange()
  {
    return $this->destRange;
  }
  
  public function setIpProtocol($ipProtocol)
  {
    $this->ipProtocol = $ipProtocol;
  }
  
  public function getIpProtocol()
  {
    return $this->ipProtocol;
  }
  
  public function setProtocolVersion($protocolVersion)
  {
    $this->protocolVersion = $protocolVersion;
  }
  
  public function getProtocolVersion()
  {
    return $this->protocolVersion;
  }
  
  public function setSrcRange($srcRange)
  {
    $this->srcRange = $srcRange;
  }
  
  public function getSrcRange()
  {
    return $this->srcRange;
  }
}


class_alias(Filter::class, 'Google_Service_Networkconnectivity_Filter');

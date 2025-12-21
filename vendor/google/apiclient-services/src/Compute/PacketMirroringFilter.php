<?php


namespace Google\Service\Compute;

class PacketMirroringFilter extends \Google\Collection
{
  
  public const DIRECTION_BOTH = 'BOTH';
  
  public const DIRECTION_EGRESS = 'EGRESS';
  
  public const DIRECTION_INGRESS = 'INGRESS';
  protected $collection_key = 'cidrRanges';
  protected $internal_gapi_mappings = [
        "iPProtocols" => "IPProtocols",
  ];
  
  public $iPProtocols;
  
  public $cidrRanges;
  
  public $direction;

  
  public function setIPProtocols($iPProtocols)
  {
    $this->iPProtocols = $iPProtocols;
  }
  
  public function getIPProtocols()
  {
    return $this->iPProtocols;
  }
  
  public function setCidrRanges($cidrRanges)
  {
    $this->cidrRanges = $cidrRanges;
  }
  
  public function getCidrRanges()
  {
    return $this->cidrRanges;
  }
  
  public function setDirection($direction)
  {
    $this->direction = $direction;
  }
  
  public function getDirection()
  {
    return $this->direction;
  }
}


class_alias(PacketMirroringFilter::class, 'Google_Service_Compute_PacketMirroringFilter');

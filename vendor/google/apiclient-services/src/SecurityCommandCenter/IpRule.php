<?php


namespace Google\Service\SecurityCommandCenter;

class IpRule extends \Google\Collection
{
  protected $collection_key = 'portRanges';
  protected $portRangesType = PortRange::class;
  protected $portRangesDataType = 'array';
  
  public $protocol;

  
  public function setPortRanges($portRanges)
  {
    $this->portRanges = $portRanges;
  }
  
  public function getPortRanges()
  {
    return $this->portRanges;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
}


class_alias(IpRule::class, 'Google_Service_SecurityCommandCenter_IpRule');

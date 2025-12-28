<?php


namespace Google\Service\Compute;

class NatIpInfo extends \Google\Collection
{
  protected $collection_key = 'natIpInfoMappings';
  protected $natIpInfoMappingsType = NatIpInfoNatIpInfoMapping::class;
  protected $natIpInfoMappingsDataType = 'array';
  
  public $natName;

  
  public function setNatIpInfoMappings($natIpInfoMappings)
  {
    $this->natIpInfoMappings = $natIpInfoMappings;
  }
  
  public function getNatIpInfoMappings()
  {
    return $this->natIpInfoMappings;
  }
  
  public function setNatName($natName)
  {
    $this->natName = $natName;
  }
  
  public function getNatName()
  {
    return $this->natName;
  }
}


class_alias(NatIpInfo::class, 'Google_Service_Compute_NatIpInfo');

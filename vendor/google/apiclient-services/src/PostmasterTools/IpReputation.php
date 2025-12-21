<?php


namespace Google\Service\PostmasterTools;

class IpReputation extends \Google\Collection
{
  
  public const REPUTATION_REPUTATION_CATEGORY_UNSPECIFIED = 'REPUTATION_CATEGORY_UNSPECIFIED';
  
  public const REPUTATION_HIGH = 'HIGH';
  
  public const REPUTATION_MEDIUM = 'MEDIUM';
  
  public const REPUTATION_LOW = 'LOW';
  
  public const REPUTATION_BAD = 'BAD';
  protected $collection_key = 'sampleIps';
  
  public $ipCount;
  
  public $reputation;
  
  public $sampleIps;

  
  public function setIpCount($ipCount)
  {
    $this->ipCount = $ipCount;
  }
  
  public function getIpCount()
  {
    return $this->ipCount;
  }
  
  public function setReputation($reputation)
  {
    $this->reputation = $reputation;
  }
  
  public function getReputation()
  {
    return $this->reputation;
  }
  
  public function setSampleIps($sampleIps)
  {
    $this->sampleIps = $sampleIps;
  }
  
  public function getSampleIps()
  {
    return $this->sampleIps;
  }
}


class_alias(IpReputation::class, 'Google_Service_PostmasterTools_IpReputation');

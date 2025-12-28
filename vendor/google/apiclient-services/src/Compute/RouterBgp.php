<?php


namespace Google\Service\Compute;

class RouterBgp extends \Google\Collection
{
  public const ADVERTISE_MODE_CUSTOM = 'CUSTOM';
  public const ADVERTISE_MODE_DEFAULT = 'DEFAULT';
  protected $collection_key = 'advertisedIpRanges';
  
  public $advertiseMode;
  
  public $advertisedGroups;
  protected $advertisedIpRangesType = RouterAdvertisedIpRange::class;
  protected $advertisedIpRangesDataType = 'array';
  
  public $asn;
  
  public $identifierRange;
  
  public $keepaliveInterval;

  
  public function setAdvertiseMode($advertiseMode)
  {
    $this->advertiseMode = $advertiseMode;
  }
  
  public function getAdvertiseMode()
  {
    return $this->advertiseMode;
  }
  
  public function setAdvertisedGroups($advertisedGroups)
  {
    $this->advertisedGroups = $advertisedGroups;
  }
  
  public function getAdvertisedGroups()
  {
    return $this->advertisedGroups;
  }
  
  public function setAdvertisedIpRanges($advertisedIpRanges)
  {
    $this->advertisedIpRanges = $advertisedIpRanges;
  }
  
  public function getAdvertisedIpRanges()
  {
    return $this->advertisedIpRanges;
  }
  
  public function setAsn($asn)
  {
    $this->asn = $asn;
  }
  
  public function getAsn()
  {
    return $this->asn;
  }
  
  public function setIdentifierRange($identifierRange)
  {
    $this->identifierRange = $identifierRange;
  }
  
  public function getIdentifierRange()
  {
    return $this->identifierRange;
  }
  
  public function setKeepaliveInterval($keepaliveInterval)
  {
    $this->keepaliveInterval = $keepaliveInterval;
  }
  
  public function getKeepaliveInterval()
  {
    return $this->keepaliveInterval;
  }
}


class_alias(RouterBgp::class, 'Google_Service_Compute_RouterBgp');

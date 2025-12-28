<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Cve extends \Google\Collection
{
  
  public const EXPLOITATION_ACTIVITY_EXPLOITATION_ACTIVITY_UNSPECIFIED = 'EXPLOITATION_ACTIVITY_UNSPECIFIED';
  
  public const EXPLOITATION_ACTIVITY_WIDE = 'WIDE';
  
  public const EXPLOITATION_ACTIVITY_CONFIRMED = 'CONFIRMED';
  
  public const EXPLOITATION_ACTIVITY_AVAILABLE = 'AVAILABLE';
  
  public const EXPLOITATION_ACTIVITY_ANTICIPATED = 'ANTICIPATED';
  
  public const EXPLOITATION_ACTIVITY_NO_KNOWN = 'NO_KNOWN';
  
  public const IMPACT_RISK_RATING_UNSPECIFIED = 'RISK_RATING_UNSPECIFIED';
  
  public const IMPACT_LOW = 'LOW';
  
  public const IMPACT_MEDIUM = 'MEDIUM';
  
  public const IMPACT_HIGH = 'HIGH';
  
  public const IMPACT_CRITICAL = 'CRITICAL';
  protected $collection_key = 'references';
  protected $cvssv3Type = GoogleCloudSecuritycenterV2Cvssv3::class;
  protected $cvssv3DataType = '';
  
  public $exploitReleaseDate;
  
  public $exploitationActivity;
  
  public $firstExploitationDate;
  
  public $id;
  
  public $impact;
  
  public $observedInTheWild;
  protected $referencesType = GoogleCloudSecuritycenterV2Reference::class;
  protected $referencesDataType = 'array';
  
  public $upstreamFixAvailable;
  
  public $zeroDay;

  
  public function setCvssv3(GoogleCloudSecuritycenterV2Cvssv3 $cvssv3)
  {
    $this->cvssv3 = $cvssv3;
  }
  
  public function getCvssv3()
  {
    return $this->cvssv3;
  }
  
  public function setExploitReleaseDate($exploitReleaseDate)
  {
    $this->exploitReleaseDate = $exploitReleaseDate;
  }
  
  public function getExploitReleaseDate()
  {
    return $this->exploitReleaseDate;
  }
  
  public function setExploitationActivity($exploitationActivity)
  {
    $this->exploitationActivity = $exploitationActivity;
  }
  
  public function getExploitationActivity()
  {
    return $this->exploitationActivity;
  }
  
  public function setFirstExploitationDate($firstExploitationDate)
  {
    $this->firstExploitationDate = $firstExploitationDate;
  }
  
  public function getFirstExploitationDate()
  {
    return $this->firstExploitationDate;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImpact($impact)
  {
    $this->impact = $impact;
  }
  
  public function getImpact()
  {
    return $this->impact;
  }
  
  public function setObservedInTheWild($observedInTheWild)
  {
    $this->observedInTheWild = $observedInTheWild;
  }
  
  public function getObservedInTheWild()
  {
    return $this->observedInTheWild;
  }
  
  public function setReferences($references)
  {
    $this->references = $references;
  }
  
  public function getReferences()
  {
    return $this->references;
  }
  
  public function setUpstreamFixAvailable($upstreamFixAvailable)
  {
    $this->upstreamFixAvailable = $upstreamFixAvailable;
  }
  
  public function getUpstreamFixAvailable()
  {
    return $this->upstreamFixAvailable;
  }
  
  public function setZeroDay($zeroDay)
  {
    $this->zeroDay = $zeroDay;
  }
  
  public function getZeroDay()
  {
    return $this->zeroDay;
  }
}


class_alias(GoogleCloudSecuritycenterV2Cve::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Cve');

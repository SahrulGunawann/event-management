<?php


namespace Google\Service\NetworkManagement;

class ConnectivityTest extends \Google\Collection
{
  protected $collection_key = 'relatedProjects';
  
  public $bypassFirewallChecks;
  
  public $createTime;
  
  public $description;
  protected $destinationType = Endpoint::class;
  protected $destinationDataType = '';
  
  public $displayName;
  
  public $labels;
  
  public $name;
  protected $probingDetailsType = ProbingDetails::class;
  protected $probingDetailsDataType = '';
  
  public $protocol;
  protected $reachabilityDetailsType = ReachabilityDetails::class;
  protected $reachabilityDetailsDataType = '';
  
  public $relatedProjects;
  protected $returnReachabilityDetailsType = ReachabilityDetails::class;
  protected $returnReachabilityDetailsDataType = '';
  
  public $roundTrip;
  protected $sourceType = Endpoint::class;
  protected $sourceDataType = '';
  
  public $updateTime;

  
  public function setBypassFirewallChecks($bypassFirewallChecks)
  {
    $this->bypassFirewallChecks = $bypassFirewallChecks;
  }
  
  public function getBypassFirewallChecks()
  {
    return $this->bypassFirewallChecks;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestination(Endpoint $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProbingDetails(ProbingDetails $probingDetails)
  {
    $this->probingDetails = $probingDetails;
  }
  
  public function getProbingDetails()
  {
    return $this->probingDetails;
  }
  
  public function setProtocol($protocol)
  {
    $this->protocol = $protocol;
  }
  
  public function getProtocol()
  {
    return $this->protocol;
  }
  
  public function setReachabilityDetails(ReachabilityDetails $reachabilityDetails)
  {
    $this->reachabilityDetails = $reachabilityDetails;
  }
  
  public function getReachabilityDetails()
  {
    return $this->reachabilityDetails;
  }
  
  public function setRelatedProjects($relatedProjects)
  {
    $this->relatedProjects = $relatedProjects;
  }
  
  public function getRelatedProjects()
  {
    return $this->relatedProjects;
  }
  
  public function setReturnReachabilityDetails(ReachabilityDetails $returnReachabilityDetails)
  {
    $this->returnReachabilityDetails = $returnReachabilityDetails;
  }
  
  public function getReturnReachabilityDetails()
  {
    return $this->returnReachabilityDetails;
  }
  
  public function setRoundTrip($roundTrip)
  {
    $this->roundTrip = $roundTrip;
  }
  
  public function getRoundTrip()
  {
    return $this->roundTrip;
  }
  
  public function setSource(Endpoint $source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ConnectivityTest::class, 'Google_Service_NetworkManagement_ConnectivityTest');

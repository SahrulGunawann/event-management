<?php


namespace Google\Service\RealTimeBidding;

class DomainCallEvidence extends \Google\Collection
{
  protected $collection_key = 'topHttpCallDomains';
  protected $topHttpCallDomainsType = DomainCalls::class;
  protected $topHttpCallDomainsDataType = 'array';
  
  public $totalHttpCallCount;

  
  public function setTopHttpCallDomains($topHttpCallDomains)
  {
    $this->topHttpCallDomains = $topHttpCallDomains;
  }
  
  public function getTopHttpCallDomains()
  {
    return $this->topHttpCallDomains;
  }
  
  public function setTotalHttpCallCount($totalHttpCallCount)
  {
    $this->totalHttpCallCount = $totalHttpCallCount;
  }
  
  public function getTotalHttpCallCount()
  {
    return $this->totalHttpCallCount;
  }
}


class_alias(DomainCallEvidence::class, 'Google_Service_RealTimeBidding_DomainCallEvidence');

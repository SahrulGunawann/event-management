<?php


namespace Google\Service\Compute;

class SslPoliciesScopedList extends \Google\Collection
{
  protected $collection_key = 'sslPolicies';
  protected $sslPoliciesType = SslPolicy::class;
  protected $sslPoliciesDataType = 'array';
  protected $warningType = SslPoliciesScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setSslPolicies($sslPolicies)
  {
    $this->sslPolicies = $sslPolicies;
  }
  
  public function getSslPolicies()
  {
    return $this->sslPolicies;
  }
  
  public function setWarning(SslPoliciesScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(SslPoliciesScopedList::class, 'Google_Service_Compute_SslPoliciesScopedList');

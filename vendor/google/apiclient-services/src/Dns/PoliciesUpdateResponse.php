<?php


namespace Google\Service\Dns;

class PoliciesUpdateResponse extends \Google\Model
{
  protected $policyType = Policy::class;
  protected $policyDataType = '';

  
  public function setPolicy(Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(PoliciesUpdateResponse::class, 'Google_Service_Dns_PoliciesUpdateResponse');

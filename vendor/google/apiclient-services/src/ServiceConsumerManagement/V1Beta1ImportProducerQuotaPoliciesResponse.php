<?php


namespace Google\Service\ServiceConsumerManagement;

class V1Beta1ImportProducerQuotaPoliciesResponse extends \Google\Collection
{
  protected $collection_key = 'policies';
  protected $policiesType = V1Beta1ProducerQuotaPolicy::class;
  protected $policiesDataType = 'array';

  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(V1Beta1ImportProducerQuotaPoliciesResponse::class, 'Google_Service_ServiceConsumerManagement_V1Beta1ImportProducerQuotaPoliciesResponse');

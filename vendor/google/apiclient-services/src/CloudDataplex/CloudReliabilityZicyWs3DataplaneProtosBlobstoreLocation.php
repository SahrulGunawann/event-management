<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosBlobstoreLocation extends \Google\Collection
{
  protected $collection_key = 'policyId';
  
  public $policyId;

  
  public function setPolicyId($policyId)
  {
    $this->policyId = $policyId;
  }
  
  public function getPolicyId()
  {
    return $this->policyId;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosBlobstoreLocation::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosBlobstoreLocation');

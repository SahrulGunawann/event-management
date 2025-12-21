<?php


namespace Google\Service\CloudDataplex;

class CloudReliabilityZicyWs3DataplaneProtosExtraParameter extends \Google\Model
{
  protected $regionalMigDistributionPolicyType = CloudReliabilityZicyWs3DataplaneProtosRegionalMigDistributionPolicy::class;
  protected $regionalMigDistributionPolicyDataType = '';

  
  public function setRegionalMigDistributionPolicy(CloudReliabilityZicyWs3DataplaneProtosRegionalMigDistributionPolicy $regionalMigDistributionPolicy)
  {
    $this->regionalMigDistributionPolicy = $regionalMigDistributionPolicy;
  }
  
  public function getRegionalMigDistributionPolicy()
  {
    return $this->regionalMigDistributionPolicy;
  }
}


class_alias(CloudReliabilityZicyWs3DataplaneProtosExtraParameter::class, 'Google_Service_CloudDataplex_CloudReliabilityZicyWs3DataplaneProtosExtraParameter');

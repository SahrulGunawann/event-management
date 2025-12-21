<?php


namespace Google\Service\CloudRedis;

class ExtraParameter extends \Google\Model
{
  protected $regionalMigDistributionPolicyType = RegionalMigDistributionPolicy::class;
  protected $regionalMigDistributionPolicyDataType = '';

  
  public function setRegionalMigDistributionPolicy(RegionalMigDistributionPolicy $regionalMigDistributionPolicy)
  {
    $this->regionalMigDistributionPolicy = $regionalMigDistributionPolicy;
  }
  
  public function getRegionalMigDistributionPolicy()
  {
    return $this->regionalMigDistributionPolicy;
  }
}


class_alias(ExtraParameter::class, 'Google_Service_CloudRedis_ExtraParameter');

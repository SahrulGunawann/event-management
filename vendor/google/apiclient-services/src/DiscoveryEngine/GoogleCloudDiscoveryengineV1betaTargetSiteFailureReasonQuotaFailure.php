<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTargetSiteFailureReasonQuotaFailure extends \Google\Model
{
  
  public $totalRequiredQuota;

  
  public function setTotalRequiredQuota($totalRequiredQuota)
  {
    $this->totalRequiredQuota = $totalRequiredQuota;
  }
  
  public function getTotalRequiredQuota()
  {
    return $this->totalRequiredQuota;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTargetSiteFailureReasonQuotaFailure::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTargetSiteFailureReasonQuotaFailure');

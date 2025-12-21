<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaTargetSiteFailureReason extends \Google\Model
{
  protected $quotaFailureType = GoogleCloudDiscoveryengineV1betaTargetSiteFailureReasonQuotaFailure::class;
  protected $quotaFailureDataType = '';

  
  public function setQuotaFailure(GoogleCloudDiscoveryengineV1betaTargetSiteFailureReasonQuotaFailure $quotaFailure)
  {
    $this->quotaFailure = $quotaFailure;
  }
  
  public function getQuotaFailure()
  {
    return $this->quotaFailure;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaTargetSiteFailureReason::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaTargetSiteFailureReason');

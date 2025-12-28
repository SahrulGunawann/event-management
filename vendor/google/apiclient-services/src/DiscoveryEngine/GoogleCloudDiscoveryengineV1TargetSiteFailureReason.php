<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1TargetSiteFailureReason extends \Google\Model
{
  protected $quotaFailureType = GoogleCloudDiscoveryengineV1TargetSiteFailureReasonQuotaFailure::class;
  protected $quotaFailureDataType = '';

  
  public function setQuotaFailure(GoogleCloudDiscoveryengineV1TargetSiteFailureReasonQuotaFailure $quotaFailure)
  {
    $this->quotaFailure = $quotaFailure;
  }
  
  public function getQuotaFailure()
  {
    return $this->quotaFailure;
  }
}


class_alias(GoogleCloudDiscoveryengineV1TargetSiteFailureReason::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1TargetSiteFailureReason');

<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReason extends \Google\Model
{
  protected $quotaFailureType = GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReasonQuotaFailure::class;
  protected $quotaFailureDataType = '';

  
  public function setQuotaFailure(GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReasonQuotaFailure $quotaFailure)
  {
    $this->quotaFailure = $quotaFailure;
  }
  
  public function getQuotaFailure()
  {
    return $this->quotaFailure;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReason::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaTargetSiteFailureReason');

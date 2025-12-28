<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentRiskReason extends \Google\Model
{
  
  public const REASON_REASON_UNSPECIFIED = 'REASON_UNSPECIFIED';
  
  public const REASON_HIGH_TRANSACTION_VELOCITY = 'HIGH_TRANSACTION_VELOCITY';
  
  public const REASON_EXCESSIVE_ENUMERATION_PATTERN = 'EXCESSIVE_ENUMERATION_PATTERN';
  
  public const REASON_SHORT_IDENTITY_HISTORY = 'SHORT_IDENTITY_HISTORY';
  
  public const REASON_GEOLOCATION_DISCREPANCY = 'GEOLOCATION_DISCREPANCY';
  
  public const REASON_ASSOCIATED_WITH_FRAUD_CLUSTER = 'ASSOCIATED_WITH_FRAUD_CLUSTER';
  
  public $reason;

  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentRiskReason::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentRiskReason');

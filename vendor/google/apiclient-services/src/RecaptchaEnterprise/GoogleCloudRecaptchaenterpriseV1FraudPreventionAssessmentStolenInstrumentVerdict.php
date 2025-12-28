<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentStolenInstrumentVerdict extends \Google\Model
{
  
  public $risk;

  
  public function setRisk($risk)
  {
    $this->risk = $risk;
  }
  
  public function getRisk()
  {
    return $this->risk;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentStolenInstrumentVerdict::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudPreventionAssessmentStolenInstrumentVerdict');

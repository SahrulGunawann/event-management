<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudSignalsUserSignals extends \Google\Model
{
  
  public $activeDaysLowerBound;
  
  public $syntheticRisk;

  
  public function setActiveDaysLowerBound($activeDaysLowerBound)
  {
    $this->activeDaysLowerBound = $activeDaysLowerBound;
  }
  
  public function getActiveDaysLowerBound()
  {
    return $this->activeDaysLowerBound;
  }
  
  public function setSyntheticRisk($syntheticRisk)
  {
    $this->syntheticRisk = $syntheticRisk;
  }
  
  public function getSyntheticRisk()
  {
    return $this->syntheticRisk;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudSignalsUserSignals::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudSignalsUserSignals');

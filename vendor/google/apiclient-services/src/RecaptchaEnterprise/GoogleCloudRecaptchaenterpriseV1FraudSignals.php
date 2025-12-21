<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudSignals extends \Google\Model
{
  protected $cardSignalsType = GoogleCloudRecaptchaenterpriseV1FraudSignalsCardSignals::class;
  protected $cardSignalsDataType = '';
  protected $userSignalsType = GoogleCloudRecaptchaenterpriseV1FraudSignalsUserSignals::class;
  protected $userSignalsDataType = '';

  
  public function setCardSignals(GoogleCloudRecaptchaenterpriseV1FraudSignalsCardSignals $cardSignals)
  {
    $this->cardSignals = $cardSignals;
  }
  
  public function getCardSignals()
  {
    return $this->cardSignals;
  }
  
  public function setUserSignals(GoogleCloudRecaptchaenterpriseV1FraudSignalsUserSignals $userSignals)
  {
    $this->userSignals = $userSignals;
  }
  
  public function getUserSignals()
  {
    return $this->userSignals;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudSignals::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudSignals');

<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1FraudSignalsCardSignals extends \Google\Collection
{
  protected $collection_key = 'cardLabels';
  
  public $cardLabels;

  
  public function setCardLabels($cardLabels)
  {
    $this->cardLabels = $cardLabels;
  }
  
  public function getCardLabels()
  {
    return $this->cardLabels;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1FraudSignalsCardSignals::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1FraudSignalsCardSignals');

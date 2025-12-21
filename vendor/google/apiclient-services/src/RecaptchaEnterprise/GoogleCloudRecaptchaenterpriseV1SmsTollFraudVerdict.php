<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1SmsTollFraudVerdict extends \Google\Collection
{
  protected $collection_key = 'reasons';
  
  public $reasons;
  
  public $risk;

  
  public function setReasons($reasons)
  {
    $this->reasons = $reasons;
  }
  
  public function getReasons()
  {
    return $this->reasons;
  }
  
  public function setRisk($risk)
  {
    $this->risk = $risk;
  }
  
  public function getRisk()
  {
    return $this->risk;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1SmsTollFraudVerdict::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1SmsTollFraudVerdict');

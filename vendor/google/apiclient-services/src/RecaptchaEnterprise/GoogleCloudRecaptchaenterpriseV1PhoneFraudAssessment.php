<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1PhoneFraudAssessment extends \Google\Model
{
  protected $smsTollFraudVerdictType = GoogleCloudRecaptchaenterpriseV1SmsTollFraudVerdict::class;
  protected $smsTollFraudVerdictDataType = '';

  
  public function setSmsTollFraudVerdict(GoogleCloudRecaptchaenterpriseV1SmsTollFraudVerdict $smsTollFraudVerdict)
  {
    $this->smsTollFraudVerdict = $smsTollFraudVerdict;
  }
  
  public function getSmsTollFraudVerdict()
  {
    return $this->smsTollFraudVerdict;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1PhoneFraudAssessment::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1PhoneFraudAssessment');

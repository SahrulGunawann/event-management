<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1RetrieveLegacySecretKeyResponse extends \Google\Model
{
  
  public $legacySecretKey;

  
  public function setLegacySecretKey($legacySecretKey)
  {
    $this->legacySecretKey = $legacySecretKey;
  }
  
  public function getLegacySecretKey()
  {
    return $this->legacySecretKey;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1RetrieveLegacySecretKeyResponse::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1RetrieveLegacySecretKeyResponse');

<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1MigrateKeyRequest extends \Google\Model
{
  
  public $skipBillingCheck;

  
  public function setSkipBillingCheck($skipBillingCheck)
  {
    $this->skipBillingCheck = $skipBillingCheck;
  }
  
  public function getSkipBillingCheck()
  {
    return $this->skipBillingCheck;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1MigrateKeyRequest::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1MigrateKeyRequest');

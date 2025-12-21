<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1AssessmentEnvironment extends \Google\Model
{
  
  public $client;
  
  public $version;

  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1AssessmentEnvironment::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1AssessmentEnvironment');

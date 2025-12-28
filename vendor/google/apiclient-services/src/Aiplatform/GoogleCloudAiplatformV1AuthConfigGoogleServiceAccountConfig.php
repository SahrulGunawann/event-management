<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfigGoogleServiceAccountConfig extends \Google\Model
{
  
  public $serviceAccount;

  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudAiplatformV1AuthConfigGoogleServiceAccountConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfigGoogleServiceAccountConfig');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfigOauthConfig extends \Google\Model
{
  
  public $accessToken;
  
  public $serviceAccount;

  
  public function setAccessToken($accessToken)
  {
    $this->accessToken = $accessToken;
  }
  
  public function getAccessToken()
  {
    return $this->accessToken;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(GoogleCloudAiplatformV1AuthConfigOauthConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfigOauthConfig');

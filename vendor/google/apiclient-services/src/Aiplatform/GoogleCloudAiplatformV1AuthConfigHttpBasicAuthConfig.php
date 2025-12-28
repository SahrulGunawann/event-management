<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfigHttpBasicAuthConfig extends \Google\Model
{
  
  public $credentialSecret;

  
  public function setCredentialSecret($credentialSecret)
  {
    $this->credentialSecret = $credentialSecret;
  }
  
  public function getCredentialSecret()
  {
    return $this->credentialSecret;
  }
}


class_alias(GoogleCloudAiplatformV1AuthConfigHttpBasicAuthConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfigHttpBasicAuthConfig');

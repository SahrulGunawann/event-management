<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedIndexAuthConfig extends \Google\Model
{
  protected $authProviderType = GoogleCloudAiplatformV1DeployedIndexAuthConfigAuthProvider::class;
  protected $authProviderDataType = '';

  
  public function setAuthProvider(GoogleCloudAiplatformV1DeployedIndexAuthConfigAuthProvider $authProvider)
  {
    $this->authProvider = $authProvider;
  }
  
  public function getAuthProvider()
  {
    return $this->authProvider;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedIndexAuthConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedIndexAuthConfig');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AuthConfigOidcConfig extends \Google\Model
{
  
  public $idToken;
  
  public $serviceAccount;

  
  public function setIdToken($idToken)
  {
    $this->idToken = $idToken;
  }
  
  public function getIdToken()
  {
    return $this->idToken;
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


class_alias(GoogleCloudAiplatformV1AuthConfigOidcConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AuthConfigOidcConfig');

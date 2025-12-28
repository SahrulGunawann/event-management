<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaServiceAccountCredentials extends \Google\Model
{
  
  public $scope;
  
  public $serviceAccount;

  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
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


class_alias(GoogleCloudIntegrationsV1alphaServiceAccountCredentials::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaServiceAccountCredentials');

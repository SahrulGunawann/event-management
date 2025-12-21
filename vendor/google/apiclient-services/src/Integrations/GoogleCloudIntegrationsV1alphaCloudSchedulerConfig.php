<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCloudSchedulerConfig extends \Google\Model
{
  
  public $cronTab;
  
  public $errorMessage;
  
  public $location;
  
  public $serviceAccountEmail;

  
  public function setCronTab($cronTab)
  {
    $this->cronTab = $cronTab;
  }
  
  public function getCronTab()
  {
    return $this->cronTab;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setServiceAccountEmail($serviceAccountEmail)
  {
    $this->serviceAccountEmail = $serviceAccountEmail;
  }
  
  public function getServiceAccountEmail()
  {
    return $this->serviceAccountEmail;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCloudSchedulerConfig::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCloudSchedulerConfig');

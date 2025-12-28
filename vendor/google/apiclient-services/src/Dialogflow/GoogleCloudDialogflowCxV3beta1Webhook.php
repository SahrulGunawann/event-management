<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1Webhook extends \Google\Model
{
  
  public $disabled;
  
  public $displayName;
  protected $genericWebServiceType = GoogleCloudDialogflowCxV3beta1WebhookGenericWebService::class;
  protected $genericWebServiceDataType = '';
  
  public $name;
  protected $serviceDirectoryType = GoogleCloudDialogflowCxV3beta1WebhookServiceDirectoryConfig::class;
  protected $serviceDirectoryDataType = '';
  
  public $timeout;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGenericWebService(GoogleCloudDialogflowCxV3beta1WebhookGenericWebService $genericWebService)
  {
    $this->genericWebService = $genericWebService;
  }
  
  public function getGenericWebService()
  {
    return $this->genericWebService;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceDirectory(GoogleCloudDialogflowCxV3beta1WebhookServiceDirectoryConfig $serviceDirectory)
  {
    $this->serviceDirectory = $serviceDirectory;
  }
  
  public function getServiceDirectory()
  {
    return $this->serviceDirectory;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1Webhook::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1Webhook');

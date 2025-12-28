<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3WebhookGenericWebServiceServiceAccountAuthConfig extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3WebhookGenericWebServiceServiceAccountAuthConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3WebhookGenericWebServiceServiceAccountAuthConfig');

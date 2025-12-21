<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolAuthenticationServiceAccountAuthConfig extends \Google\Model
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


class_alias(GoogleCloudDialogflowCxV3ToolAuthenticationServiceAccountAuthConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolAuthenticationServiceAccountAuthConfig');

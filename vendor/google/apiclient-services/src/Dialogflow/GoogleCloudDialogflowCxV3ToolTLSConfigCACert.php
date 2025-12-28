<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolTLSConfigCACert extends \Google\Model
{
  
  public $cert;
  
  public $displayName;

  
  public function setCert($cert)
  {
    $this->cert = $cert;
  }
  
  public function getCert()
  {
    return $this->cert;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolTLSConfigCACert::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolTLSConfigCACert');

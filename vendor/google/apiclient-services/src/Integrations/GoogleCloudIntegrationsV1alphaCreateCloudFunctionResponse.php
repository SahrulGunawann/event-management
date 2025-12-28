<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCreateCloudFunctionResponse extends \Google\Model
{
  
  public $triggerUrl;

  
  public function setTriggerUrl($triggerUrl)
  {
    $this->triggerUrl = $triggerUrl;
  }
  
  public function getTriggerUrl()
  {
    return $this->triggerUrl;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCreateCloudFunctionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCreateCloudFunctionResponse');

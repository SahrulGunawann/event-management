<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaToggleHttpRequest extends \Google\Model
{
  
  public $enableHttpCall;

  
  public function setEnableHttpCall($enableHttpCall)
  {
    $this->enableHttpCall = $enableHttpCall;
  }
  
  public function getEnableHttpCall()
  {
    return $this->enableHttpCall;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaToggleHttpRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaToggleHttpRequest');

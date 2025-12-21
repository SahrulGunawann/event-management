<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowRequest extends \Google\Model
{
  
  public $intent;
  
  public $updater;

  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setUpdater($updater)
  {
    $this->updater = $updater;
  }
  
  public function getUpdater()
  {
    return $this->updater;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateAndUpdateAgentFlowRequest');

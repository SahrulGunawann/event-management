<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteEventResponse extends \Google\Model
{
  
  public $executionId;

  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecuteEventResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteEventResponse');

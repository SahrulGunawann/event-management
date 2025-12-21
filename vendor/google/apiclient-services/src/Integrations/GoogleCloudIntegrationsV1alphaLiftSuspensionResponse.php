<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaLiftSuspensionResponse extends \Google\Model
{
  
  public $eventExecutionInfoId;

  
  public function setEventExecutionInfoId($eventExecutionInfoId)
  {
    $this->eventExecutionInfoId = $eventExecutionInfoId;
  }
  
  public function getEventExecutionInfoId()
  {
    return $this->eventExecutionInfoId;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaLiftSuspensionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaLiftSuspensionResponse');

<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCancelExecutionResponse extends \Google\Model
{
  
  public $isCanceled;

  
  public function setIsCanceled($isCanceled)
  {
    $this->isCanceled = $isCanceled;
  }
  
  public function getIsCanceled()
  {
    return $this->isCanceled;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCancelExecutionResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCancelExecutionResponse');

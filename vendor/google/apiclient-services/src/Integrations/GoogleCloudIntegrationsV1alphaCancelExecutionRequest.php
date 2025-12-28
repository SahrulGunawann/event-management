<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaCancelExecutionRequest extends \Google\Model
{
  
  public $cancelReason;

  
  public function setCancelReason($cancelReason)
  {
    $this->cancelReason = $cancelReason;
  }
  
  public function getCancelReason()
  {
    return $this->cancelReason;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaCancelExecutionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaCancelExecutionRequest');

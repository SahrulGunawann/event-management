<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaResolveSuspensionRequest extends \Google\Model
{
  protected $suspensionType = GoogleCloudIntegrationsV1alphaSuspension::class;
  protected $suspensionDataType = '';

  
  public function setSuspension(GoogleCloudIntegrationsV1alphaSuspension $suspension)
  {
    $this->suspension = $suspension;
  }
  
  public function getSuspension()
  {
    return $this->suspension;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaResolveSuspensionRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaResolveSuspensionRequest');

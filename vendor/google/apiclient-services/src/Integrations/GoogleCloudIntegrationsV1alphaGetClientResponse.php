<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGetClientResponse extends \Google\Model
{
  protected $clientType = GoogleCloudIntegrationsV1alphaClientConfig::class;
  protected $clientDataType = '';

  
  public function setClient(GoogleCloudIntegrationsV1alphaClientConfig $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGetClientResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGetClientResponse');

<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGetClientMetadataResponse extends \Google\Model
{
  protected $propertiesType = GoogleCloudIntegrationsV1alphaProjectProperties::class;
  protected $propertiesDataType = '';

  
  public function setProperties(GoogleCloudIntegrationsV1alphaProjectProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGetClientMetadataResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGetClientMetadataResponse');

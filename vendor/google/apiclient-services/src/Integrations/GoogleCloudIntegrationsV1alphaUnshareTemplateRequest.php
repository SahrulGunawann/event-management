<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUnshareTemplateRequest extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $resourceNames;

  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUnshareTemplateRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUnshareTemplateRequest');

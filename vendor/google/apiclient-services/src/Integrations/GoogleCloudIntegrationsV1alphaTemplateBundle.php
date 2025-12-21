<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTemplateBundle extends \Google\Collection
{
  protected $collection_key = 'subIntegrationVersionTemplates';
  protected $integrationVersionTemplateType = GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate::class;
  protected $integrationVersionTemplateDataType = '';
  protected $subIntegrationVersionTemplatesType = GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate::class;
  protected $subIntegrationVersionTemplatesDataType = 'array';

  
  public function setIntegrationVersionTemplate(GoogleCloudIntegrationsV1alphaIntegrationVersionTemplate $integrationVersionTemplate)
  {
    $this->integrationVersionTemplate = $integrationVersionTemplate;
  }
  
  public function getIntegrationVersionTemplate()
  {
    return $this->integrationVersionTemplate;
  }
  
  public function setSubIntegrationVersionTemplates($subIntegrationVersionTemplates)
  {
    $this->subIntegrationVersionTemplates = $subIntegrationVersionTemplates;
  }
  
  public function getSubIntegrationVersionTemplates()
  {
    return $this->subIntegrationVersionTemplates;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaTemplateBundle::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTemplateBundle');

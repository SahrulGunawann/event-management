<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaProvisionClientPostProcessorRequest extends \Google\Collection
{
  protected $collection_key = 'workflows';
  
  public $workflows;

  
  public function setWorkflows($workflows)
  {
    $this->workflows = $workflows;
  }
  
  public function getWorkflows()
  {
    return $this->workflows;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaProvisionClientPostProcessorRequest::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaProvisionClientPostProcessorRequest');

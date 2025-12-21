<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaSearchTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'templates';
  
  public $nextPageToken;
  protected $templatesType = GoogleCloudIntegrationsV1alphaTemplate::class;
  protected $templatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTemplates($templates)
  {
    $this->templates = $templates;
  }
  
  public function getTemplates()
  {
    return $this->templates;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaSearchTemplatesResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaSearchTemplatesResponse');

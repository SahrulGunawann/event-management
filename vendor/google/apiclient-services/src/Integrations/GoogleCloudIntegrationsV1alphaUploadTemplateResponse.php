<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUploadTemplateResponse extends \Google\Model
{
  protected $templateType = GoogleCloudIntegrationsV1alphaTemplate::class;
  protected $templateDataType = '';

  
  public function setTemplate(GoogleCloudIntegrationsV1alphaTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaUploadTemplateResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUploadTemplateResponse');

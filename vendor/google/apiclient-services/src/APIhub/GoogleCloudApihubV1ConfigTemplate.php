<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ConfigTemplate extends \Google\Collection
{
  protected $collection_key = 'additionalConfigTemplate';
  protected $additionalConfigTemplateType = GoogleCloudApihubV1ConfigVariableTemplate::class;
  protected $additionalConfigTemplateDataType = 'array';
  protected $authConfigTemplateType = GoogleCloudApihubV1AuthConfigTemplate::class;
  protected $authConfigTemplateDataType = '';

  
  public function setAdditionalConfigTemplate($additionalConfigTemplate)
  {
    $this->additionalConfigTemplate = $additionalConfigTemplate;
  }
  
  public function getAdditionalConfigTemplate()
  {
    return $this->additionalConfigTemplate;
  }
  
  public function setAuthConfigTemplate(GoogleCloudApihubV1AuthConfigTemplate $authConfigTemplate)
  {
    $this->authConfigTemplate = $authConfigTemplate;
  }
  
  public function getAuthConfigTemplate()
  {
    return $this->authConfigTemplate;
  }
}


class_alias(GoogleCloudApihubV1ConfigTemplate::class, 'Google_Service_APIhub_GoogleCloudApihubV1ConfigTemplate');

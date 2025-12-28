<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecResponse extends \Google\Model
{
  
  public $openApiSpec;

  
  public function setOpenApiSpec($openApiSpec)
  {
    $this->openApiSpec = $openApiSpec;
  }
  
  public function getOpenApiSpec()
  {
    return $this->openApiSpec;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaGenerateOpenApiSpecResponse');

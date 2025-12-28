<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegrationConfigParameter extends \Google\Model
{
  protected $parameterType = GoogleCloudIntegrationsV1alphaIntegrationParameter::class;
  protected $parameterDataType = '';
  protected $valueType = GoogleCloudIntegrationsV1alphaValueType::class;
  protected $valueDataType = '';

  
  public function setParameter(GoogleCloudIntegrationsV1alphaIntegrationParameter $parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setValue(GoogleCloudIntegrationsV1alphaValueType $value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaIntegrationConfigParameter::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegrationConfigParameter');

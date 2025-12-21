<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1ApiHubResource extends \Google\Model
{
  protected $apiType = GoogleCloudApihubV1Api::class;
  protected $apiDataType = '';
  protected $definitionType = GoogleCloudApihubV1Definition::class;
  protected $definitionDataType = '';
  protected $deploymentType = GoogleCloudApihubV1Deployment::class;
  protected $deploymentDataType = '';
  protected $operationType = GoogleCloudApihubV1ApiOperation::class;
  protected $operationDataType = '';
  protected $specType = GoogleCloudApihubV1Spec::class;
  protected $specDataType = '';
  protected $versionType = GoogleCloudApihubV1Version::class;
  protected $versionDataType = '';

  
  public function setApi(GoogleCloudApihubV1Api $api)
  {
    $this->api = $api;
  }
  
  public function getApi()
  {
    return $this->api;
  }
  
  public function setDefinition(GoogleCloudApihubV1Definition $definition)
  {
    $this->definition = $definition;
  }
  
  public function getDefinition()
  {
    return $this->definition;
  }
  
  public function setDeployment(GoogleCloudApihubV1Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setOperation(GoogleCloudApihubV1ApiOperation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setSpec(GoogleCloudApihubV1Spec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setVersion(GoogleCloudApihubV1Version $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudApihubV1ApiHubResource::class, 'Google_Service_APIhub_GoogleCloudApihubV1ApiHubResource');

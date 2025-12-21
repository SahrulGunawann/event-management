<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1FlattenedApiVersionDeploymentView extends \Google\Model
{
  protected $apiType = GoogleCloudApihubV1Api::class;
  protected $apiDataType = '';
  protected $deploymentType = GoogleCloudApihubV1Deployment::class;
  protected $deploymentDataType = '';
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
  
  public function setDeployment(GoogleCloudApihubV1Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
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


class_alias(GoogleCloudApihubV1FlattenedApiVersionDeploymentView::class, 'Google_Service_APIhub_GoogleCloudApihubV1FlattenedApiVersionDeploymentView');

<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1DeploymentMetadata extends \Google\Model
{
  protected $deploymentType = GoogleCloudApihubV1Deployment::class;
  protected $deploymentDataType = '';
  
  public $originalCreateTime;
  
  public $originalId;
  
  public $originalUpdateTime;

  
  public function setDeployment(GoogleCloudApihubV1Deployment $deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setOriginalCreateTime($originalCreateTime)
  {
    $this->originalCreateTime = $originalCreateTime;
  }
  
  public function getOriginalCreateTime()
  {
    return $this->originalCreateTime;
  }
  
  public function setOriginalId($originalId)
  {
    $this->originalId = $originalId;
  }
  
  public function getOriginalId()
  {
    return $this->originalId;
  }
  
  public function setOriginalUpdateTime($originalUpdateTime)
  {
    $this->originalUpdateTime = $originalUpdateTime;
  }
  
  public function getOriginalUpdateTime()
  {
    return $this->originalUpdateTime;
  }
}


class_alias(GoogleCloudApihubV1DeploymentMetadata::class, 'Google_Service_APIhub_GoogleCloudApihubV1DeploymentMetadata');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployedIndexRef extends \Google\Model
{
  
  public $deployedIndexId;
  
  public $displayName;
  
  public $indexEndpoint;

  
  public function setDeployedIndexId($deployedIndexId)
  {
    $this->deployedIndexId = $deployedIndexId;
  }
  
  public function getDeployedIndexId()
  {
    return $this->deployedIndexId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIndexEndpoint($indexEndpoint)
  {
    $this->indexEndpoint = $indexEndpoint;
  }
  
  public function getIndexEndpoint()
  {
    return $this->indexEndpoint;
  }
}


class_alias(GoogleCloudAiplatformV1DeployedIndexRef::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployedIndexRef');

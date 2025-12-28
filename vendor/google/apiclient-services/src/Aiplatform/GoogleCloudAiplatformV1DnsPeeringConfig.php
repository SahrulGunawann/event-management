<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DnsPeeringConfig extends \Google\Model
{
  
  public $domain;
  
  public $targetNetwork;
  
  public $targetProject;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setTargetNetwork($targetNetwork)
  {
    $this->targetNetwork = $targetNetwork;
  }
  
  public function getTargetNetwork()
  {
    return $this->targetNetwork;
  }
  
  public function setTargetProject($targetProject)
  {
    $this->targetProject = $targetProject;
  }
  
  public function getTargetProject()
  {
    return $this->targetProject;
  }
}


class_alias(GoogleCloudAiplatformV1DnsPeeringConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DnsPeeringConfig');

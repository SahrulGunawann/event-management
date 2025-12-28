<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PurgeArtifactsRequest extends \Google\Model
{
  
  public $filter;
  
  public $force;

  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
}


class_alias(GoogleCloudAiplatformV1PurgeArtifactsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PurgeArtifactsRequest');

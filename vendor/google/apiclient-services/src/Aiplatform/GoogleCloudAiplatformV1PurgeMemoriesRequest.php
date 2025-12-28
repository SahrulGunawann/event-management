<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PurgeMemoriesRequest extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1PurgeMemoriesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PurgeMemoriesRequest');

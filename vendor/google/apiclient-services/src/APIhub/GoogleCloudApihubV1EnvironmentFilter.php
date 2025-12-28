<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1EnvironmentFilter extends \Google\Collection
{
  protected $collection_key = 'environments';
  
  public $allEnvironments;
  
  public $environments;

  
  public function setAllEnvironments($allEnvironments)
  {
    $this->allEnvironments = $allEnvironments;
  }
  
  public function getAllEnvironments()
  {
    return $this->allEnvironments;
  }
  
  public function setEnvironments($environments)
  {
    $this->environments = $environments;
  }
  
  public function getEnvironments()
  {
    return $this->environments;
  }
}


class_alias(GoogleCloudApihubV1EnvironmentFilter::class, 'Google_Service_APIhub_GoogleCloudApihubV1EnvironmentFilter');

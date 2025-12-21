<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EnvironmentSessionStatus extends \Google\Model
{
  
  public $active;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
}


class_alias(GoogleCloudDataplexV1EnvironmentSessionStatus::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EnvironmentSessionStatus');

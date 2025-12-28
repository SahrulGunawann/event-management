<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2RevisionScaling extends \Google\Model
{
  
  public $maxInstanceCount;
  
  public $minInstanceCount;

  
  public function setMaxInstanceCount($maxInstanceCount)
  {
    $this->maxInstanceCount = $maxInstanceCount;
  }
  
  public function getMaxInstanceCount()
  {
    return $this->maxInstanceCount;
  }
  
  public function setMinInstanceCount($minInstanceCount)
  {
    $this->minInstanceCount = $minInstanceCount;
  }
  
  public function getMinInstanceCount()
  {
    return $this->minInstanceCount;
  }
}


class_alias(GoogleCloudRunV2RevisionScaling::class, 'Google_Service_CloudRun_GoogleCloudRunV2RevisionScaling');

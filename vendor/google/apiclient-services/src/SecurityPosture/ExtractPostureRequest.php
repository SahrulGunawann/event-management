<?php


namespace Google\Service\SecurityPosture;

class ExtractPostureRequest extends \Google\Model
{
  
  public $postureId;
  
  public $workload;

  
  public function setPostureId($postureId)
  {
    $this->postureId = $postureId;
  }
  
  public function getPostureId()
  {
    return $this->postureId;
  }
  
  public function setWorkload($workload)
  {
    $this->workload = $workload;
  }
  
  public function getWorkload()
  {
    return $this->workload;
  }
}


class_alias(ExtractPostureRequest::class, 'Google_Service_SecurityPosture_ExtractPostureRequest');

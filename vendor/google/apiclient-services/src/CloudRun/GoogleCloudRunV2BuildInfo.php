<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2BuildInfo extends \Google\Model
{
  
  public $functionTarget;
  
  public $sourceLocation;

  
  public function setFunctionTarget($functionTarget)
  {
    $this->functionTarget = $functionTarget;
  }
  
  public function getFunctionTarget()
  {
    return $this->functionTarget;
  }
  
  public function setSourceLocation($sourceLocation)
  {
    $this->sourceLocation = $sourceLocation;
  }
  
  public function getSourceLocation()
  {
    return $this->sourceLocation;
  }
}


class_alias(GoogleCloudRunV2BuildInfo::class, 'Google_Service_CloudRun_GoogleCloudRunV2BuildInfo');

<?php


namespace Google\Service\Dataproc;

class BuildInfo extends \Google\Model
{
  
  public $buildKey;
  
  public $buildValue;

  
  public function setBuildKey($buildKey)
  {
    $this->buildKey = $buildKey;
  }
  
  public function getBuildKey()
  {
    return $this->buildKey;
  }
  
  public function setBuildValue($buildValue)
  {
    $this->buildValue = $buildValue;
  }
  
  public function getBuildValue()
  {
    return $this->buildValue;
  }
}


class_alias(BuildInfo::class, 'Google_Service_Dataproc_BuildInfo');

<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2EmptyDirVolumeSource extends \Google\Model
{
  
  public const MEDIUM_MEDIUM_UNSPECIFIED = 'MEDIUM_UNSPECIFIED';
  
  public const MEDIUM_MEMORY = 'MEMORY';
  
  public $medium;
  
  public $sizeLimit;

  
  public function setMedium($medium)
  {
    $this->medium = $medium;
  }
  
  public function getMedium()
  {
    return $this->medium;
  }
  
  public function setSizeLimit($sizeLimit)
  {
    $this->sizeLimit = $sizeLimit;
  }
  
  public function getSizeLimit()
  {
    return $this->sizeLimit;
  }
}


class_alias(GoogleCloudRunV2EmptyDirVolumeSource::class, 'Google_Service_CloudRun_GoogleCloudRunV2EmptyDirVolumeSource');

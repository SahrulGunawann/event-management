<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1DiskConfig extends \Google\Model
{
  
  public $bootDiskSizeGb;
  
  public $bootDiskType;

  
  public function setBootDiskSizeGb($bootDiskSizeGb)
  {
    $this->bootDiskSizeGb = $bootDiskSizeGb;
  }
  
  public function getBootDiskSizeGb()
  {
    return $this->bootDiskSizeGb;
  }
  
  public function setBootDiskType($bootDiskType)
  {
    $this->bootDiskType = $bootDiskType;
  }
  
  public function getBootDiskType()
  {
    return $this->bootDiskType;
  }
}


class_alias(GoogleCloudMlV1DiskConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1DiskConfig');

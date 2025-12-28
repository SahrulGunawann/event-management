<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DiskSpec extends \Google\Model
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


class_alias(GoogleCloudAiplatformV1DiskSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DiskSpec');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PersistentDiskSpec extends \Google\Model
{
  
  public $diskSizeGb;
  
  public $diskType;

  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
}


class_alias(GoogleCloudAiplatformV1PersistentDiskSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PersistentDiskSpec');

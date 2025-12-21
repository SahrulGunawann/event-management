<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2GCSVolumeSource extends \Google\Collection
{
  protected $collection_key = 'mountOptions';
  
  public $bucket;
  
  public $mountOptions;
  
  public $readOnly;

  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setMountOptions($mountOptions)
  {
    $this->mountOptions = $mountOptions;
  }
  
  public function getMountOptions()
  {
    return $this->mountOptions;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
}


class_alias(GoogleCloudRunV2GCSVolumeSource::class, 'Google_Service_CloudRun_GoogleCloudRunV2GCSVolumeSource');

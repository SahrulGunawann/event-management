<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2SourceCode extends \Google\Model
{
  protected $cloudStorageSourceType = GoogleCloudRunV2CloudStorageSource::class;
  protected $cloudStorageSourceDataType = '';

  
  public function setCloudStorageSource(GoogleCloudRunV2CloudStorageSource $cloudStorageSource)
  {
    $this->cloudStorageSource = $cloudStorageSource;
  }
  
  public function getCloudStorageSource()
  {
    return $this->cloudStorageSource;
  }
}


class_alias(GoogleCloudRunV2SourceCode::class, 'Google_Service_CloudRun_GoogleCloudRunV2SourceCode');

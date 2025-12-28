<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Metadata extends \Google\Model
{
  
  public $metadata;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
}


class_alias(GoogleCloudRunV2Metadata::class, 'Google_Service_CloudRun_GoogleCloudRunV2Metadata');

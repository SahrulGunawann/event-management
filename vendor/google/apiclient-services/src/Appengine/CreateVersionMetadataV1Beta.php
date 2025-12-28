<?php


namespace Google\Service\Appengine;

class CreateVersionMetadataV1Beta extends \Google\Model
{
  
  public $cloudBuildId;

  
  public function setCloudBuildId($cloudBuildId)
  {
    $this->cloudBuildId = $cloudBuildId;
  }
  
  public function getCloudBuildId()
  {
    return $this->cloudBuildId;
  }
}


class_alias(CreateVersionMetadataV1Beta::class, 'Google_Service_Appengine_CreateVersionMetadataV1Beta');

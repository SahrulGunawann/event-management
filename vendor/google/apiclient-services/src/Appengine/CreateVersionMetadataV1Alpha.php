<?php


namespace Google\Service\Appengine;

class CreateVersionMetadataV1Alpha extends \Google\Model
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


class_alias(CreateVersionMetadataV1Alpha::class, 'Google_Service_Appengine_CreateVersionMetadataV1Alpha');

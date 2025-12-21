<?php


namespace Google\Service\TrafficDirectorService;

class BuildVersion extends \Google\Model
{
  
  public $metadata;
  protected $versionType = SemanticVersion::class;
  protected $versionDataType = '';

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setVersion(SemanticVersion $version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(BuildVersion::class, 'Google_Service_TrafficDirectorService_BuildVersion');

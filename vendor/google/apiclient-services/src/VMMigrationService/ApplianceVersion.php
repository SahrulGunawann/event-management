<?php


namespace Google\Service\VMMigrationService;

class ApplianceVersion extends \Google\Model
{
  
  public $critical;
  
  public $releaseNotesUri;
  
  public $uri;
  
  public $version;

  
  public function setCritical($critical)
  {
    $this->critical = $critical;
  }
  
  public function getCritical()
  {
    return $this->critical;
  }
  
  public function setReleaseNotesUri($releaseNotesUri)
  {
    $this->releaseNotesUri = $releaseNotesUri;
  }
  
  public function getReleaseNotesUri()
  {
    return $this->releaseNotesUri;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ApplianceVersion::class, 'Google_Service_VMMigrationService_ApplianceVersion');

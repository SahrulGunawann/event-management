<?php


namespace Google\Service\MigrationCenterAPI;

class ReportArtifactLink extends \Google\Model
{
  
  public $uri;
  
  public $uriExpirationTime;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
  
  public function setUriExpirationTime($uriExpirationTime)
  {
    $this->uriExpirationTime = $uriExpirationTime;
  }
  
  public function getUriExpirationTime()
  {
    return $this->uriExpirationTime;
  }
}


class_alias(ReportArtifactLink::class, 'Google_Service_MigrationCenterAPI_ReportArtifactLink');

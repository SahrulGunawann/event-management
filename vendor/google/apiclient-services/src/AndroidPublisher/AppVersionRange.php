<?php


namespace Google\Service\AndroidPublisher;

class AppVersionRange extends \Google\Model
{
  
  public $versionCodeEnd;
  
  public $versionCodeStart;

  
  public function setVersionCodeEnd($versionCodeEnd)
  {
    $this->versionCodeEnd = $versionCodeEnd;
  }
  
  public function getVersionCodeEnd()
  {
    return $this->versionCodeEnd;
  }
  
  public function setVersionCodeStart($versionCodeStart)
  {
    $this->versionCodeStart = $versionCodeStart;
  }
  
  public function getVersionCodeStart()
  {
    return $this->versionCodeStart;
  }
}


class_alias(AppVersionRange::class, 'Google_Service_AndroidPublisher_AppVersionRange');

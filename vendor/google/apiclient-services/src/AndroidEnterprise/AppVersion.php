<?php


namespace Google\Service\AndroidEnterprise;

class AppVersion extends \Google\Collection
{
  public const TRACK_appTrackUnspecified = 'appTrackUnspecified';
  public const TRACK_production = 'production';
  public const TRACK_beta = 'beta';
  public const TRACK_alpha = 'alpha';
  protected $collection_key = 'trackId';
  
  public $isProduction;
  
  public $targetSdkVersion;
  
  public $track;
  
  public $trackId;
  
  public $versionCode;
  
  public $versionString;

  
  public function setIsProduction($isProduction)
  {
    $this->isProduction = $isProduction;
  }
  
  public function getIsProduction()
  {
    return $this->isProduction;
  }
  
  public function setTargetSdkVersion($targetSdkVersion)
  {
    $this->targetSdkVersion = $targetSdkVersion;
  }
  
  public function getTargetSdkVersion()
  {
    return $this->targetSdkVersion;
  }
  
  public function setTrack($track)
  {
    $this->track = $track;
  }
  
  public function getTrack()
  {
    return $this->track;
  }
  
  public function setTrackId($trackId)
  {
    $this->trackId = $trackId;
  }
  
  public function getTrackId()
  {
    return $this->trackId;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
  
  public function setVersionString($versionString)
  {
    $this->versionString = $versionString;
  }
  
  public function getVersionString()
  {
    return $this->versionString;
  }
}


class_alias(AppVersion::class, 'Google_Service_AndroidEnterprise_AppVersion');

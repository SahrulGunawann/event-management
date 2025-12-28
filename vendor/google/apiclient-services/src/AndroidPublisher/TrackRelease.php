<?php


namespace Google\Service\AndroidPublisher;

class TrackRelease extends \Google\Collection
{
  
  public const STATUS_statusUnspecified = 'statusUnspecified';
  
  public const STATUS_draft = 'draft';
  
  public const STATUS_inProgress = 'inProgress';
  
  public const STATUS_halted = 'halted';
  
  public const STATUS_completed = 'completed';
  protected $collection_key = 'versionCodes';
  protected $countryTargetingType = CountryTargeting::class;
  protected $countryTargetingDataType = '';
  
  public $inAppUpdatePriority;
  
  public $name;
  protected $releaseNotesType = LocalizedText::class;
  protected $releaseNotesDataType = 'array';
  
  public $status;
  
  public $userFraction;
  
  public $versionCodes;

  
  public function setCountryTargeting(CountryTargeting $countryTargeting)
  {
    $this->countryTargeting = $countryTargeting;
  }
  
  public function getCountryTargeting()
  {
    return $this->countryTargeting;
  }
  
  public function setInAppUpdatePriority($inAppUpdatePriority)
  {
    $this->inAppUpdatePriority = $inAppUpdatePriority;
  }
  
  public function getInAppUpdatePriority()
  {
    return $this->inAppUpdatePriority;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setReleaseNotes($releaseNotes)
  {
    $this->releaseNotes = $releaseNotes;
  }
  
  public function getReleaseNotes()
  {
    return $this->releaseNotes;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  public function setUserFraction($userFraction)
  {
    $this->userFraction = $userFraction;
  }
  public function getUserFraction()
  {
    return $this->userFraction;
  }
  
  public function setVersionCodes($versionCodes)
  {
    $this->versionCodes = $versionCodes;
  }
  
  public function getVersionCodes()
  {
    return $this->versionCodes;
  }
}


class_alias(TrackRelease::class, 'Google_Service_AndroidPublisher_TrackRelease');

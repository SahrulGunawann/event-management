<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaChangeHistoryEvent extends \Google\Collection
{
  
  public const ACTOR_TYPE_ACTOR_TYPE_UNSPECIFIED = 'ACTOR_TYPE_UNSPECIFIED';
  
  public const ACTOR_TYPE_USER = 'USER';
  
  public const ACTOR_TYPE_SYSTEM = 'SYSTEM';
  
  public const ACTOR_TYPE_SUPPORT = 'SUPPORT';
  protected $collection_key = 'changes';
  
  public $actorType;
  
  public $changeTime;
  protected $changesType = GoogleAnalyticsAdminV1betaChangeHistoryChange::class;
  protected $changesDataType = 'array';
  
  public $changesFiltered;
  
  public $id;
  
  public $userActorEmail;

  
  public function setActorType($actorType)
  {
    $this->actorType = $actorType;
  }
  
  public function getActorType()
  {
    return $this->actorType;
  }
  
  public function setChangeTime($changeTime)
  {
    $this->changeTime = $changeTime;
  }
  
  public function getChangeTime()
  {
    return $this->changeTime;
  }
  
  public function setChanges($changes)
  {
    $this->changes = $changes;
  }
  
  public function getChanges()
  {
    return $this->changes;
  }
  
  public function setChangesFiltered($changesFiltered)
  {
    $this->changesFiltered = $changesFiltered;
  }
  
  public function getChangesFiltered()
  {
    return $this->changesFiltered;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setUserActorEmail($userActorEmail)
  {
    $this->userActorEmail = $userActorEmail;
  }
  
  public function getUserActorEmail()
  {
    return $this->userActorEmail;
  }
}


class_alias(GoogleAnalyticsAdminV1betaChangeHistoryEvent::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaChangeHistoryEvent');

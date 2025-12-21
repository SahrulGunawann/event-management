<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaChangeHistoryEvent extends \Google\Collection
{
  protected $collection_key = 'changes';
  
  public $actorType;
  
  public $changeTime;
  protected $changesType = GoogleAnalyticsAdminV1alphaChangeHistoryChange::class;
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


class_alias(GoogleAnalyticsAdminV1alphaChangeHistoryEvent::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaChangeHistoryEvent');

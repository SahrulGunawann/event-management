<?php


namespace Google\Service\Games;

class AchievementUpdateRequest extends \Google\Model
{
  
  public const UPDATE_TYPE_REVEAL = 'REVEAL';
  
  public const UPDATE_TYPE_UNLOCK = 'UNLOCK';
  
  public const UPDATE_TYPE_INCREMENT = 'INCREMENT';
  
  public const UPDATE_TYPE_SET_STEPS_AT_LEAST = 'SET_STEPS_AT_LEAST';
  
  public $achievementId;
  protected $incrementPayloadType = GamesAchievementIncrement::class;
  protected $incrementPayloadDataType = '';
  
  public $kind;
  protected $setStepsAtLeastPayloadType = GamesAchievementSetStepsAtLeast::class;
  protected $setStepsAtLeastPayloadDataType = '';
  
  public $updateType;

  
  public function setAchievementId($achievementId)
  {
    $this->achievementId = $achievementId;
  }
  
  public function getAchievementId()
  {
    return $this->achievementId;
  }
  
  public function setIncrementPayload(GamesAchievementIncrement $incrementPayload)
  {
    $this->incrementPayload = $incrementPayload;
  }
  
  public function getIncrementPayload()
  {
    return $this->incrementPayload;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setSetStepsAtLeastPayload(GamesAchievementSetStepsAtLeast $setStepsAtLeastPayload)
  {
    $this->setStepsAtLeastPayload = $setStepsAtLeastPayload;
  }
  
  public function getSetStepsAtLeastPayload()
  {
    return $this->setStepsAtLeastPayload;
  }
  
  public function setUpdateType($updateType)
  {
    $this->updateType = $updateType;
  }
  
  public function getUpdateType()
  {
    return $this->updateType;
  }
}


class_alias(AchievementUpdateRequest::class, 'Google_Service_Games_AchievementUpdateRequest');

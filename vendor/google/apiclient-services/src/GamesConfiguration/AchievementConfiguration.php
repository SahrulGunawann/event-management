<?php


namespace Google\Service\GamesConfiguration;

class AchievementConfiguration extends \Google\Model
{
  
  public const ACHIEVEMENT_TYPE_ACHIEVEMENT_TYPE_UNSPECIFIED = 'ACHIEVEMENT_TYPE_UNSPECIFIED';
  
  public const ACHIEVEMENT_TYPE_STANDARD = 'STANDARD';
  
  public const ACHIEVEMENT_TYPE_INCREMENTAL = 'INCREMENTAL';
  
  public const INITIAL_STATE_INITIAL_STATE_UNSPECIFIED = 'INITIAL_STATE_UNSPECIFIED';
  
  public const INITIAL_STATE_HIDDEN = 'HIDDEN';
  
  public const INITIAL_STATE_REVEALED = 'REVEALED';
  
  public $achievementType;
  protected $draftType = AchievementConfigurationDetail::class;
  protected $draftDataType = '';
  
  public $id;
  
  public $initialState;
  
  public $kind;
  protected $publishedType = AchievementConfigurationDetail::class;
  protected $publishedDataType = '';
  
  public $stepsToUnlock;
  
  public $token;

  
  public function setAchievementType($achievementType)
  {
    $this->achievementType = $achievementType;
  }
  
  public function getAchievementType()
  {
    return $this->achievementType;
  }
  
  public function setDraft(AchievementConfigurationDetail $draft)
  {
    $this->draft = $draft;
  }
  
  public function getDraft()
  {
    return $this->draft;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInitialState($initialState)
  {
    $this->initialState = $initialState;
  }
  
  public function getInitialState()
  {
    return $this->initialState;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPublished(AchievementConfigurationDetail $published)
  {
    $this->published = $published;
  }
  
  public function getPublished()
  {
    return $this->published;
  }
  
  public function setStepsToUnlock($stepsToUnlock)
  {
    $this->stepsToUnlock = $stepsToUnlock;
  }
  
  public function getStepsToUnlock()
  {
    return $this->stepsToUnlock;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(AchievementConfiguration::class, 'Google_Service_GamesConfiguration_AchievementConfiguration');

<?php


namespace Google\Service\Games;

class PlayerExperienceInfo extends \Google\Model
{
  
  public $currentExperiencePoints;
  protected $currentLevelType = PlayerLevel::class;
  protected $currentLevelDataType = '';
  
  public $kind;
  
  public $lastLevelUpTimestampMillis;
  protected $nextLevelType = PlayerLevel::class;
  protected $nextLevelDataType = '';

  
  public function setCurrentExperiencePoints($currentExperiencePoints)
  {
    $this->currentExperiencePoints = $currentExperiencePoints;
  }
  
  public function getCurrentExperiencePoints()
  {
    return $this->currentExperiencePoints;
  }
  
  public function setCurrentLevel(PlayerLevel $currentLevel)
  {
    $this->currentLevel = $currentLevel;
  }
  
  public function getCurrentLevel()
  {
    return $this->currentLevel;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLastLevelUpTimestampMillis($lastLevelUpTimestampMillis)
  {
    $this->lastLevelUpTimestampMillis = $lastLevelUpTimestampMillis;
  }
  
  public function getLastLevelUpTimestampMillis()
  {
    return $this->lastLevelUpTimestampMillis;
  }
  
  public function setNextLevel(PlayerLevel $nextLevel)
  {
    $this->nextLevel = $nextLevel;
  }
  
  public function getNextLevel()
  {
    return $this->nextLevel;
  }
}


class_alias(PlayerExperienceInfo::class, 'Google_Service_Games_PlayerExperienceInfo');

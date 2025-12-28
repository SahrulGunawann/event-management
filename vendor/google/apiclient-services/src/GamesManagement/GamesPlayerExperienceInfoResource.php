<?php


namespace Google\Service\GamesManagement;

class GamesPlayerExperienceInfoResource extends \Google\Model
{
  
  public $currentExperiencePoints;
  protected $currentLevelType = GamesPlayerLevelResource::class;
  protected $currentLevelDataType = '';
  
  public $lastLevelUpTimestampMillis;
  protected $nextLevelType = GamesPlayerLevelResource::class;
  protected $nextLevelDataType = '';

  
  public function setCurrentExperiencePoints($currentExperiencePoints)
  {
    $this->currentExperiencePoints = $currentExperiencePoints;
  }
  
  public function getCurrentExperiencePoints()
  {
    return $this->currentExperiencePoints;
  }
  
  public function setCurrentLevel(GamesPlayerLevelResource $currentLevel)
  {
    $this->currentLevel = $currentLevel;
  }
  
  public function getCurrentLevel()
  {
    return $this->currentLevel;
  }
  
  public function setLastLevelUpTimestampMillis($lastLevelUpTimestampMillis)
  {
    $this->lastLevelUpTimestampMillis = $lastLevelUpTimestampMillis;
  }
  
  public function getLastLevelUpTimestampMillis()
  {
    return $this->lastLevelUpTimestampMillis;
  }
  
  public function setNextLevel(GamesPlayerLevelResource $nextLevel)
  {
    $this->nextLevel = $nextLevel;
  }
  
  public function getNextLevel()
  {
    return $this->nextLevel;
  }
}


class_alias(GamesPlayerExperienceInfoResource::class, 'Google_Service_GamesManagement_GamesPlayerExperienceInfoResource');

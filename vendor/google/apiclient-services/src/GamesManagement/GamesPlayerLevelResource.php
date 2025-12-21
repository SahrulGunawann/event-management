<?php


namespace Google\Service\GamesManagement;

class GamesPlayerLevelResource extends \Google\Model
{
  
  public $level;
  
  public $maxExperiencePoints;
  
  public $minExperiencePoints;

  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setMaxExperiencePoints($maxExperiencePoints)
  {
    $this->maxExperiencePoints = $maxExperiencePoints;
  }
  
  public function getMaxExperiencePoints()
  {
    return $this->maxExperiencePoints;
  }
  
  public function setMinExperiencePoints($minExperiencePoints)
  {
    $this->minExperiencePoints = $minExperiencePoints;
  }
  
  public function getMinExperiencePoints()
  {
    return $this->minExperiencePoints;
  }
}


class_alias(GamesPlayerLevelResource::class, 'Google_Service_GamesManagement_GamesPlayerLevelResource');

<?php


namespace Google\Service\Games;

class AchievementUpdateMultipleResponse extends \Google\Collection
{
  protected $collection_key = 'updatedAchievements';
  
  public $kind;
  protected $updatedAchievementsType = AchievementUpdateResponse::class;
  protected $updatedAchievementsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUpdatedAchievements($updatedAchievements)
  {
    $this->updatedAchievements = $updatedAchievements;
  }
  
  public function getUpdatedAchievements()
  {
    return $this->updatedAchievements;
  }
}


class_alias(AchievementUpdateMultipleResponse::class, 'Google_Service_Games_AchievementUpdateMultipleResponse');

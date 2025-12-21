<?php


namespace Google\Service\GamesManagement;

class AchievementResetMultipleForAllRequest extends \Google\Collection
{
  protected $collection_key = 'achievement_ids';
  protected $internal_gapi_mappings = [
        "achievementIds" => "achievement_ids",
  ];
  
  public $achievementIds;
  
  public $kind;

  
  public function setAchievementIds($achievementIds)
  {
    $this->achievementIds = $achievementIds;
  }
  
  public function getAchievementIds()
  {
    return $this->achievementIds;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(AchievementResetMultipleForAllRequest::class, 'Google_Service_GamesManagement_AchievementResetMultipleForAllRequest');

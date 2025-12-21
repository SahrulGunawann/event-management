<?php


namespace Google\Service\Games;

class AchievementUpdateMultipleRequest extends \Google\Collection
{
  protected $collection_key = 'updates';
  
  public $kind;
  protected $updatesType = AchievementUpdateRequest::class;
  protected $updatesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setUpdates($updates)
  {
    $this->updates = $updates;
  }
  
  public function getUpdates()
  {
    return $this->updates;
  }
}


class_alias(AchievementUpdateMultipleRequest::class, 'Google_Service_Games_AchievementUpdateMultipleRequest');

<?php


namespace Google\Service\VersionHistory;

class RolloutData extends \Google\Collection
{
  protected $collection_key = 'tag';
  
  public $rolloutName;
  
  public $tag;

  
  public function setRolloutName($rolloutName)
  {
    $this->rolloutName = $rolloutName;
  }
  
  public function getRolloutName()
  {
    return $this->rolloutName;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(RolloutData::class, 'Google_Service_VersionHistory_RolloutData');

<?php


namespace Google\Service\AnalyticsReporting;

class GoalSetData extends \Google\Collection
{
  protected $collection_key = 'goals';
  protected $goalsType = GoalData::class;
  protected $goalsDataType = 'array';

  
  public function setGoals($goals)
  {
    $this->goals = $goals;
  }
  
  public function getGoals()
  {
    return $this->goals;
  }
}


class_alias(GoalSetData::class, 'Google_Service_AnalyticsReporting_GoalSetData');

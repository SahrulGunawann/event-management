<?php


namespace Google\Service\Classroom;

class RubricGrade extends \Google\Model
{
  
  public $criterionId;
  
  public $levelId;
  
  public $points;

  
  public function setCriterionId($criterionId)
  {
    $this->criterionId = $criterionId;
  }
  
  public function getCriterionId()
  {
    return $this->criterionId;
  }
  
  public function setLevelId($levelId)
  {
    $this->levelId = $levelId;
  }
  
  public function getLevelId()
  {
    return $this->levelId;
  }
  public function setPoints($points)
  {
    $this->points = $points;
  }
  public function getPoints()
  {
    return $this->points;
  }
}


class_alias(RubricGrade::class, 'Google_Service_Classroom_RubricGrade');

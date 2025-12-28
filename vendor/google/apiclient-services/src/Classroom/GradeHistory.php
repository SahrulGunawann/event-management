<?php


namespace Google\Service\Classroom;

class GradeHistory extends \Google\Model
{
  
  public const GRADE_CHANGE_TYPE_UNKNOWN_GRADE_CHANGE_TYPE = 'UNKNOWN_GRADE_CHANGE_TYPE';
  
  public const GRADE_CHANGE_TYPE_DRAFT_GRADE_POINTS_EARNED_CHANGE = 'DRAFT_GRADE_POINTS_EARNED_CHANGE';
  
  public const GRADE_CHANGE_TYPE_ASSIGNED_GRADE_POINTS_EARNED_CHANGE = 'ASSIGNED_GRADE_POINTS_EARNED_CHANGE';
  
  public const GRADE_CHANGE_TYPE_MAX_POINTS_CHANGE = 'MAX_POINTS_CHANGE';
  
  public $actorUserId;
  
  public $gradeChangeType;
  
  public $gradeTimestamp;
  
  public $maxPoints;
  
  public $pointsEarned;

  
  public function setActorUserId($actorUserId)
  {
    $this->actorUserId = $actorUserId;
  }
  
  public function getActorUserId()
  {
    return $this->actorUserId;
  }
  
  public function setGradeChangeType($gradeChangeType)
  {
    $this->gradeChangeType = $gradeChangeType;
  }
  
  public function getGradeChangeType()
  {
    return $this->gradeChangeType;
  }
  
  public function setGradeTimestamp($gradeTimestamp)
  {
    $this->gradeTimestamp = $gradeTimestamp;
  }
  
  public function getGradeTimestamp()
  {
    return $this->gradeTimestamp;
  }
  public function setMaxPoints($maxPoints)
  {
    $this->maxPoints = $maxPoints;
  }
  public function getMaxPoints()
  {
    return $this->maxPoints;
  }
  public function setPointsEarned($pointsEarned)
  {
    $this->pointsEarned = $pointsEarned;
  }
  public function getPointsEarned()
  {
    return $this->pointsEarned;
  }
}


class_alias(GradeHistory::class, 'Google_Service_Classroom_GradeHistory');

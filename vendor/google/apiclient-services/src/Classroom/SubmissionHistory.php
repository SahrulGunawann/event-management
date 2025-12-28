<?php


namespace Google\Service\Classroom;

class SubmissionHistory extends \Google\Model
{
  protected $gradeHistoryType = GradeHistory::class;
  protected $gradeHistoryDataType = '';
  protected $stateHistoryType = StateHistory::class;
  protected $stateHistoryDataType = '';

  
  public function setGradeHistory(GradeHistory $gradeHistory)
  {
    $this->gradeHistory = $gradeHistory;
  }
  
  public function getGradeHistory()
  {
    return $this->gradeHistory;
  }
  
  public function setStateHistory(StateHistory $stateHistory)
  {
    $this->stateHistory = $stateHistory;
  }
  
  public function getStateHistory()
  {
    return $this->stateHistory;
  }
}


class_alias(SubmissionHistory::class, 'Google_Service_Classroom_SubmissionHistory');

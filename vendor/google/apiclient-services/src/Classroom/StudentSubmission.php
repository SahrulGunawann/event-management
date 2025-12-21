<?php


namespace Google\Service\Classroom;

class StudentSubmission extends \Google\Collection
{
  
  public const COURSE_WORK_TYPE_COURSE_WORK_TYPE_UNSPECIFIED = 'COURSE_WORK_TYPE_UNSPECIFIED';
  
  public const COURSE_WORK_TYPE_ASSIGNMENT = 'ASSIGNMENT';
  
  public const COURSE_WORK_TYPE_SHORT_ANSWER_QUESTION = 'SHORT_ANSWER_QUESTION';
  
  public const COURSE_WORK_TYPE_MULTIPLE_CHOICE_QUESTION = 'MULTIPLE_CHOICE_QUESTION';
  
  public const STATE_SUBMISSION_STATE_UNSPECIFIED = 'SUBMISSION_STATE_UNSPECIFIED';
  
  public const STATE_NEW = 'NEW';
  
  public const STATE_CREATED = 'CREATED';
  
  public const STATE_TURNED_IN = 'TURNED_IN';
  
  public const STATE_RETURNED = 'RETURNED';
  
  public const STATE_RECLAIMED_BY_STUDENT = 'RECLAIMED_BY_STUDENT';
  protected $collection_key = 'submissionHistory';
  
  public $alternateLink;
  
  public $assignedGrade;
  protected $assignedRubricGradesType = RubricGrade::class;
  protected $assignedRubricGradesDataType = 'map';
  protected $assignmentSubmissionType = AssignmentSubmission::class;
  protected $assignmentSubmissionDataType = '';
  
  public $associatedWithDeveloper;
  
  public $courseId;
  
  public $courseWorkId;
  
  public $courseWorkType;
  
  public $creationTime;
  
  public $draftGrade;
  protected $draftRubricGradesType = RubricGrade::class;
  protected $draftRubricGradesDataType = 'map';
  
  public $id;
  
  public $late;
  protected $multipleChoiceSubmissionType = MultipleChoiceSubmission::class;
  protected $multipleChoiceSubmissionDataType = '';
  protected $shortAnswerSubmissionType = ShortAnswerSubmission::class;
  protected $shortAnswerSubmissionDataType = '';
  
  public $state;
  protected $submissionHistoryType = SubmissionHistory::class;
  protected $submissionHistoryDataType = 'array';
  
  public $updateTime;
  
  public $userId;

  
  public function setAlternateLink($alternateLink)
  {
    $this->alternateLink = $alternateLink;
  }
  
  public function getAlternateLink()
  {
    return $this->alternateLink;
  }
  public function setAssignedGrade($assignedGrade)
  {
    $this->assignedGrade = $assignedGrade;
  }
  public function getAssignedGrade()
  {
    return $this->assignedGrade;
  }
  
  public function setAssignedRubricGrades($assignedRubricGrades)
  {
    $this->assignedRubricGrades = $assignedRubricGrades;
  }
  
  public function getAssignedRubricGrades()
  {
    return $this->assignedRubricGrades;
  }
  
  public function setAssignmentSubmission(AssignmentSubmission $assignmentSubmission)
  {
    $this->assignmentSubmission = $assignmentSubmission;
  }
  
  public function getAssignmentSubmission()
  {
    return $this->assignmentSubmission;
  }
  
  public function setAssociatedWithDeveloper($associatedWithDeveloper)
  {
    $this->associatedWithDeveloper = $associatedWithDeveloper;
  }
  
  public function getAssociatedWithDeveloper()
  {
    return $this->associatedWithDeveloper;
  }
  
  public function setCourseId($courseId)
  {
    $this->courseId = $courseId;
  }
  
  public function getCourseId()
  {
    return $this->courseId;
  }
  
  public function setCourseWorkId($courseWorkId)
  {
    $this->courseWorkId = $courseWorkId;
  }
  
  public function getCourseWorkId()
  {
    return $this->courseWorkId;
  }
  
  public function setCourseWorkType($courseWorkType)
  {
    $this->courseWorkType = $courseWorkType;
  }
  
  public function getCourseWorkType()
  {
    return $this->courseWorkType;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  public function setDraftGrade($draftGrade)
  {
    $this->draftGrade = $draftGrade;
  }
  public function getDraftGrade()
  {
    return $this->draftGrade;
  }
  
  public function setDraftRubricGrades($draftRubricGrades)
  {
    $this->draftRubricGrades = $draftRubricGrades;
  }
  
  public function getDraftRubricGrades()
  {
    return $this->draftRubricGrades;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLate($late)
  {
    $this->late = $late;
  }
  
  public function getLate()
  {
    return $this->late;
  }
  
  public function setMultipleChoiceSubmission(MultipleChoiceSubmission $multipleChoiceSubmission)
  {
    $this->multipleChoiceSubmission = $multipleChoiceSubmission;
  }
  
  public function getMultipleChoiceSubmission()
  {
    return $this->multipleChoiceSubmission;
  }
  
  public function setShortAnswerSubmission(ShortAnswerSubmission $shortAnswerSubmission)
  {
    $this->shortAnswerSubmission = $shortAnswerSubmission;
  }
  
  public function getShortAnswerSubmission()
  {
    return $this->shortAnswerSubmission;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubmissionHistory($submissionHistory)
  {
    $this->submissionHistory = $submissionHistory;
  }
  
  public function getSubmissionHistory()
  {
    return $this->submissionHistory;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(StudentSubmission::class, 'Google_Service_Classroom_StudentSubmission');

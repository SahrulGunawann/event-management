<?php


namespace Google\Service\Classroom;

class CourseWork extends \Google\Collection
{
  
  public const ASSIGNEE_MODE_ASSIGNEE_MODE_UNSPECIFIED = 'ASSIGNEE_MODE_UNSPECIFIED';
  
  public const ASSIGNEE_MODE_ALL_STUDENTS = 'ALL_STUDENTS';
  
  public const ASSIGNEE_MODE_INDIVIDUAL_STUDENTS = 'INDIVIDUAL_STUDENTS';
  
  public const STATE_COURSE_WORK_STATE_UNSPECIFIED = 'COURSE_WORK_STATE_UNSPECIFIED';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_DELETED = 'DELETED';
  
  public const SUBMISSION_MODIFICATION_MODE_SUBMISSION_MODIFICATION_MODE_UNSPECIFIED = 'SUBMISSION_MODIFICATION_MODE_UNSPECIFIED';
  
  public const SUBMISSION_MODIFICATION_MODE_MODIFIABLE_UNTIL_TURNED_IN = 'MODIFIABLE_UNTIL_TURNED_IN';
  
  public const SUBMISSION_MODIFICATION_MODE_MODIFIABLE = 'MODIFIABLE';
  
  public const WORK_TYPE_COURSE_WORK_TYPE_UNSPECIFIED = 'COURSE_WORK_TYPE_UNSPECIFIED';
  
  public const WORK_TYPE_ASSIGNMENT = 'ASSIGNMENT';
  
  public const WORK_TYPE_SHORT_ANSWER_QUESTION = 'SHORT_ANSWER_QUESTION';
  
  public const WORK_TYPE_MULTIPLE_CHOICE_QUESTION = 'MULTIPLE_CHOICE_QUESTION';
  protected $collection_key = 'materials';
  
  public $alternateLink;
  
  public $assigneeMode;
  protected $assignmentType = Assignment::class;
  protected $assignmentDataType = '';
  
  public $associatedWithDeveloper;
  
  public $courseId;
  
  public $creationTime;
  
  public $creatorUserId;
  
  public $description;
  protected $dueDateType = Date::class;
  protected $dueDateDataType = '';
  protected $dueTimeType = TimeOfDay::class;
  protected $dueTimeDataType = '';
  protected $gradeCategoryType = GradeCategory::class;
  protected $gradeCategoryDataType = '';
  
  public $gradingPeriodId;
  
  public $id;
  protected $individualStudentsOptionsType = IndividualStudentsOptions::class;
  protected $individualStudentsOptionsDataType = '';
  protected $materialsType = Material::class;
  protected $materialsDataType = 'array';
  
  public $maxPoints;
  protected $multipleChoiceQuestionType = MultipleChoiceQuestion::class;
  protected $multipleChoiceQuestionDataType = '';
  
  public $scheduledTime;
  
  public $state;
  
  public $submissionModificationMode;
  
  public $title;
  
  public $topicId;
  
  public $updateTime;
  
  public $workType;

  
  public function setAlternateLink($alternateLink)
  {
    $this->alternateLink = $alternateLink;
  }
  
  public function getAlternateLink()
  {
    return $this->alternateLink;
  }
  
  public function setAssigneeMode($assigneeMode)
  {
    $this->assigneeMode = $assigneeMode;
  }
  
  public function getAssigneeMode()
  {
    return $this->assigneeMode;
  }
  
  public function setAssignment(Assignment $assignment)
  {
    $this->assignment = $assignment;
  }
  
  public function getAssignment()
  {
    return $this->assignment;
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
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setCreatorUserId($creatorUserId)
  {
    $this->creatorUserId = $creatorUserId;
  }
  
  public function getCreatorUserId()
  {
    return $this->creatorUserId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDueDate(Date $dueDate)
  {
    $this->dueDate = $dueDate;
  }
  
  public function getDueDate()
  {
    return $this->dueDate;
  }
  
  public function setDueTime(TimeOfDay $dueTime)
  {
    $this->dueTime = $dueTime;
  }
  
  public function getDueTime()
  {
    return $this->dueTime;
  }
  
  public function setGradeCategory(GradeCategory $gradeCategory)
  {
    $this->gradeCategory = $gradeCategory;
  }
  
  public function getGradeCategory()
  {
    return $this->gradeCategory;
  }
  
  public function setGradingPeriodId($gradingPeriodId)
  {
    $this->gradingPeriodId = $gradingPeriodId;
  }
  
  public function getGradingPeriodId()
  {
    return $this->gradingPeriodId;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIndividualStudentsOptions(IndividualStudentsOptions $individualStudentsOptions)
  {
    $this->individualStudentsOptions = $individualStudentsOptions;
  }
  
  public function getIndividualStudentsOptions()
  {
    return $this->individualStudentsOptions;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
  public function setMaxPoints($maxPoints)
  {
    $this->maxPoints = $maxPoints;
  }
  public function getMaxPoints()
  {
    return $this->maxPoints;
  }
  
  public function setMultipleChoiceQuestion(MultipleChoiceQuestion $multipleChoiceQuestion)
  {
    $this->multipleChoiceQuestion = $multipleChoiceQuestion;
  }
  
  public function getMultipleChoiceQuestion()
  {
    return $this->multipleChoiceQuestion;
  }
  
  public function setScheduledTime($scheduledTime)
  {
    $this->scheduledTime = $scheduledTime;
  }
  
  public function getScheduledTime()
  {
    return $this->scheduledTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubmissionModificationMode($submissionModificationMode)
  {
    $this->submissionModificationMode = $submissionModificationMode;
  }
  
  public function getSubmissionModificationMode()
  {
    return $this->submissionModificationMode;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setTopicId($topicId)
  {
    $this->topicId = $topicId;
  }
  
  public function getTopicId()
  {
    return $this->topicId;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWorkType($workType)
  {
    $this->workType = $workType;
  }
  
  public function getWorkType()
  {
    return $this->workType;
  }
}


class_alias(CourseWork::class, 'Google_Service_Classroom_CourseWork');

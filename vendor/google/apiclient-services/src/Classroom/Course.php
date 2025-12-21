<?php


namespace Google\Service\Classroom;

class Course extends \Google\Collection
{
  
  public const COURSE_STATE_COURSE_STATE_UNSPECIFIED = 'COURSE_STATE_UNSPECIFIED';
  
  public const COURSE_STATE_ACTIVE = 'ACTIVE';
  
  public const COURSE_STATE_ARCHIVED = 'ARCHIVED';
  
  public const COURSE_STATE_PROVISIONED = 'PROVISIONED';
  
  public const COURSE_STATE_DECLINED = 'DECLINED';
  
  public const COURSE_STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'courseMaterialSets';
  
  public $alternateLink;
  
  public $calendarId;
  
  public $courseGroupEmail;
  protected $courseMaterialSetsType = CourseMaterialSet::class;
  protected $courseMaterialSetsDataType = 'array';
  
  public $courseState;
  
  public $creationTime;
  
  public $description;
  
  public $descriptionHeading;
  
  public $enrollmentCode;
  protected $gradebookSettingsType = GradebookSettings::class;
  protected $gradebookSettingsDataType = '';
  
  public $guardiansEnabled;
  
  public $id;
  
  public $name;
  
  public $ownerId;
  
  public $room;
  
  public $section;
  protected $teacherFolderType = DriveFolder::class;
  protected $teacherFolderDataType = '';
  
  public $teacherGroupEmail;
  
  public $updateTime;

  
  public function setAlternateLink($alternateLink)
  {
    $this->alternateLink = $alternateLink;
  }
  
  public function getAlternateLink()
  {
    return $this->alternateLink;
  }
  
  public function setCalendarId($calendarId)
  {
    $this->calendarId = $calendarId;
  }
  
  public function getCalendarId()
  {
    return $this->calendarId;
  }
  
  public function setCourseGroupEmail($courseGroupEmail)
  {
    $this->courseGroupEmail = $courseGroupEmail;
  }
  
  public function getCourseGroupEmail()
  {
    return $this->courseGroupEmail;
  }
  
  public function setCourseMaterialSets($courseMaterialSets)
  {
    $this->courseMaterialSets = $courseMaterialSets;
  }
  
  public function getCourseMaterialSets()
  {
    return $this->courseMaterialSets;
  }
  
  public function setCourseState($courseState)
  {
    $this->courseState = $courseState;
  }
  
  public function getCourseState()
  {
    return $this->courseState;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDescriptionHeading($descriptionHeading)
  {
    $this->descriptionHeading = $descriptionHeading;
  }
  
  public function getDescriptionHeading()
  {
    return $this->descriptionHeading;
  }
  
  public function setEnrollmentCode($enrollmentCode)
  {
    $this->enrollmentCode = $enrollmentCode;
  }
  
  public function getEnrollmentCode()
  {
    return $this->enrollmentCode;
  }
  
  public function setGradebookSettings(GradebookSettings $gradebookSettings)
  {
    $this->gradebookSettings = $gradebookSettings;
  }
  
  public function getGradebookSettings()
  {
    return $this->gradebookSettings;
  }
  
  public function setGuardiansEnabled($guardiansEnabled)
  {
    $this->guardiansEnabled = $guardiansEnabled;
  }
  
  public function getGuardiansEnabled()
  {
    return $this->guardiansEnabled;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwnerId($ownerId)
  {
    $this->ownerId = $ownerId;
  }
  
  public function getOwnerId()
  {
    return $this->ownerId;
  }
  
  public function setRoom($room)
  {
    $this->room = $room;
  }
  
  public function getRoom()
  {
    return $this->room;
  }
  
  public function setSection($section)
  {
    $this->section = $section;
  }
  
  public function getSection()
  {
    return $this->section;
  }
  
  public function setTeacherFolder(DriveFolder $teacherFolder)
  {
    $this->teacherFolder = $teacherFolder;
  }
  
  public function getTeacherFolder()
  {
    return $this->teacherFolder;
  }
  
  public function setTeacherGroupEmail($teacherGroupEmail)
  {
    $this->teacherGroupEmail = $teacherGroupEmail;
  }
  
  public function getTeacherGroupEmail()
  {
    return $this->teacherGroupEmail;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Course::class, 'Google_Service_Classroom_Course');

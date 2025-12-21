<?php


namespace Google\Service\Classroom;

class Announcement extends \Google\Collection
{
  
  public const ASSIGNEE_MODE_ASSIGNEE_MODE_UNSPECIFIED = 'ASSIGNEE_MODE_UNSPECIFIED';
  
  public const ASSIGNEE_MODE_ALL_STUDENTS = 'ALL_STUDENTS';
  
  public const ASSIGNEE_MODE_INDIVIDUAL_STUDENTS = 'INDIVIDUAL_STUDENTS';
  
  public const STATE_ANNOUNCEMENT_STATE_UNSPECIFIED = 'ANNOUNCEMENT_STATE_UNSPECIFIED';
  
  public const STATE_PUBLISHED = 'PUBLISHED';
  
  public const STATE_DRAFT = 'DRAFT';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'materials';
  
  public $alternateLink;
  
  public $assigneeMode;
  
  public $courseId;
  
  public $creationTime;
  
  public $creatorUserId;
  
  public $id;
  protected $individualStudentsOptionsType = IndividualStudentsOptions::class;
  protected $individualStudentsOptionsDataType = '';
  protected $materialsType = Material::class;
  protected $materialsDataType = 'array';
  
  public $scheduledTime;
  
  public $state;
  
  public $text;
  
  public $updateTime;

  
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
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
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


class_alias(Announcement::class, 'Google_Service_Classroom_Announcement');

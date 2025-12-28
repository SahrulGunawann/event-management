<?php


namespace Google\Service\Classroom;

class Rubric extends \Google\Collection
{
  protected $collection_key = 'criteria';
  
  public $courseId;
  
  public $courseWorkId;
  
  public $creationTime;
  protected $criteriaType = Criterion::class;
  protected $criteriaDataType = 'array';
  
  public $id;
  
  public $sourceSpreadsheetId;
  
  public $updateTime;

  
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
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setCriteria($criteria)
  {
    $this->criteria = $criteria;
  }
  
  public function getCriteria()
  {
    return $this->criteria;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setSourceSpreadsheetId($sourceSpreadsheetId)
  {
    $this->sourceSpreadsheetId = $sourceSpreadsheetId;
  }
  
  public function getSourceSpreadsheetId()
  {
    return $this->sourceSpreadsheetId;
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


class_alias(Rubric::class, 'Google_Service_Classroom_Rubric');

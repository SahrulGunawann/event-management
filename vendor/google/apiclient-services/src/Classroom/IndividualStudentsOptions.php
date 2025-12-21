<?php


namespace Google\Service\Classroom;

class IndividualStudentsOptions extends \Google\Collection
{
  protected $collection_key = 'studentIds';
  
  public $studentIds;

  
  public function setStudentIds($studentIds)
  {
    $this->studentIds = $studentIds;
  }
  
  public function getStudentIds()
  {
    return $this->studentIds;
  }
}


class_alias(IndividualStudentsOptions::class, 'Google_Service_Classroom_IndividualStudentsOptions');

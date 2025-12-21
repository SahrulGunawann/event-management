<?php


namespace Google\Service\Classroom;

class ModifyIndividualStudentsOptions extends \Google\Collection
{
  protected $collection_key = 'removeStudentIds';
  
  public $addStudentIds;
  
  public $removeStudentIds;

  
  public function setAddStudentIds($addStudentIds)
  {
    $this->addStudentIds = $addStudentIds;
  }
  
  public function getAddStudentIds()
  {
    return $this->addStudentIds;
  }
  
  public function setRemoveStudentIds($removeStudentIds)
  {
    $this->removeStudentIds = $removeStudentIds;
  }
  
  public function getRemoveStudentIds()
  {
    return $this->removeStudentIds;
  }
}


class_alias(ModifyIndividualStudentsOptions::class, 'Google_Service_Classroom_ModifyIndividualStudentsOptions');

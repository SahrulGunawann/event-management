<?php


namespace Google\Service\Classroom;

class ListTeachersResponse extends \Google\Collection
{
  protected $collection_key = 'teachers';
  
  public $nextPageToken;
  protected $teachersType = Teacher::class;
  protected $teachersDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTeachers($teachers)
  {
    $this->teachers = $teachers;
  }
  
  public function getTeachers()
  {
    return $this->teachers;
  }
}


class_alias(ListTeachersResponse::class, 'Google_Service_Classroom_ListTeachersResponse');

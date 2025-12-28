<?php


namespace Google\Service\Classroom;

class ListStudentsResponse extends \Google\Collection
{
  protected $collection_key = 'students';
  
  public $nextPageToken;
  protected $studentsType = Student::class;
  protected $studentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStudents($students)
  {
    $this->students = $students;
  }
  
  public function getStudents()
  {
    return $this->students;
  }
}


class_alias(ListStudentsResponse::class, 'Google_Service_Classroom_ListStudentsResponse');

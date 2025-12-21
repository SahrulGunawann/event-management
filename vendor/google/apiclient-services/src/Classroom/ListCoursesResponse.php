<?php


namespace Google\Service\Classroom;

class ListCoursesResponse extends \Google\Collection
{
  protected $collection_key = 'courses';
  protected $coursesType = Course::class;
  protected $coursesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCourses($courses)
  {
    $this->courses = $courses;
  }
  
  public function getCourses()
  {
    return $this->courses;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListCoursesResponse::class, 'Google_Service_Classroom_ListCoursesResponse');

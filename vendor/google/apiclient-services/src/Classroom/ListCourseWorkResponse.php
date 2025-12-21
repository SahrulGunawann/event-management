<?php


namespace Google\Service\Classroom;

class ListCourseWorkResponse extends \Google\Collection
{
  protected $collection_key = 'courseWork';
  protected $courseWorkType = CourseWork::class;
  protected $courseWorkDataType = 'array';
  
  public $nextPageToken;

  
  public function setCourseWork($courseWork)
  {
    $this->courseWork = $courseWork;
  }
  
  public function getCourseWork()
  {
    return $this->courseWork;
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


class_alias(ListCourseWorkResponse::class, 'Google_Service_Classroom_ListCourseWorkResponse');

<?php


namespace Google\Service\Classroom;

class ListStudentSubmissionsResponse extends \Google\Collection
{
  protected $collection_key = 'studentSubmissions';
  
  public $nextPageToken;
  protected $studentSubmissionsType = StudentSubmission::class;
  protected $studentSubmissionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStudentSubmissions($studentSubmissions)
  {
    $this->studentSubmissions = $studentSubmissions;
  }
  
  public function getStudentSubmissions()
  {
    return $this->studentSubmissions;
  }
}


class_alias(ListStudentSubmissionsResponse::class, 'Google_Service_Classroom_ListStudentSubmissionsResponse');

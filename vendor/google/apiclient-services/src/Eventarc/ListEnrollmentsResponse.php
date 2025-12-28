<?php


namespace Google\Service\Eventarc;

class ListEnrollmentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $enrollmentsType = Enrollment::class;
  protected $enrollmentsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setEnrollments($enrollments)
  {
    $this->enrollments = $enrollments;
  }
  
  public function getEnrollments()
  {
    return $this->enrollments;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListEnrollmentsResponse::class, 'Google_Service_Eventarc_ListEnrollmentsResponse');

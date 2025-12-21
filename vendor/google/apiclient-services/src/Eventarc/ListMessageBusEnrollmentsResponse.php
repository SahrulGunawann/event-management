<?php


namespace Google\Service\Eventarc;

class ListMessageBusEnrollmentsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $enrollments;
  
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


class_alias(ListMessageBusEnrollmentsResponse::class, 'Google_Service_Eventarc_ListMessageBusEnrollmentsResponse');

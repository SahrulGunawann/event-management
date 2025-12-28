<?php


namespace Google\Service\BigQueryReservation;

class SearchAllAssignmentsResponse extends \Google\Collection
{
  protected $collection_key = 'assignments';
  protected $assignmentsType = Assignment::class;
  protected $assignmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssignments($assignments)
  {
    $this->assignments = $assignments;
  }
  
  public function getAssignments()
  {
    return $this->assignments;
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


class_alias(SearchAllAssignmentsResponse::class, 'Google_Service_BigQueryReservation_SearchAllAssignmentsResponse');

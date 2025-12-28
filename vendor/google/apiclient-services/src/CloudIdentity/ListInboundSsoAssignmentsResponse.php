<?php


namespace Google\Service\CloudIdentity;

class ListInboundSsoAssignmentsResponse extends \Google\Collection
{
  protected $collection_key = 'inboundSsoAssignments';
  protected $inboundSsoAssignmentsType = InboundSsoAssignment::class;
  protected $inboundSsoAssignmentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInboundSsoAssignments($inboundSsoAssignments)
  {
    $this->inboundSsoAssignments = $inboundSsoAssignments;
  }
  
  public function getInboundSsoAssignments()
  {
    return $this->inboundSsoAssignments;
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


class_alias(ListInboundSsoAssignmentsResponse::class, 'Google_Service_CloudIdentity_ListInboundSsoAssignmentsResponse');

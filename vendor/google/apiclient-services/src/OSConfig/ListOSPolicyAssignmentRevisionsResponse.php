<?php


namespace Google\Service\OSConfig;

class ListOSPolicyAssignmentRevisionsResponse extends \Google\Collection
{
  protected $collection_key = 'osPolicyAssignments';
  
  public $nextPageToken;
  protected $osPolicyAssignmentsType = OSPolicyAssignment::class;
  protected $osPolicyAssignmentsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOsPolicyAssignments($osPolicyAssignments)
  {
    $this->osPolicyAssignments = $osPolicyAssignments;
  }
  
  public function getOsPolicyAssignments()
  {
    return $this->osPolicyAssignments;
  }
}


class_alias(ListOSPolicyAssignmentRevisionsResponse::class, 'Google_Service_OSConfig_ListOSPolicyAssignmentRevisionsResponse');

<?php


namespace Google\Service\OSConfig;

class ListOSPolicyAssignmentReportsResponse extends \Google\Collection
{
  protected $collection_key = 'osPolicyAssignmentReports';
  
  public $nextPageToken;
  protected $osPolicyAssignmentReportsType = OSPolicyAssignmentReport::class;
  protected $osPolicyAssignmentReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOsPolicyAssignmentReports($osPolicyAssignmentReports)
  {
    $this->osPolicyAssignmentReports = $osPolicyAssignmentReports;
  }
  
  public function getOsPolicyAssignmentReports()
  {
    return $this->osPolicyAssignmentReports;
  }
}


class_alias(ListOSPolicyAssignmentReportsResponse::class, 'Google_Service_OSConfig_ListOSPolicyAssignmentReportsResponse');

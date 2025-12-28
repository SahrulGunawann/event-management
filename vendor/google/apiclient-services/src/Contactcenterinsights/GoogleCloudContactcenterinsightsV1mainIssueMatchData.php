<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainIssueMatchData extends \Google\Model
{
  protected $issueAssignmentType = GoogleCloudContactcenterinsightsV1mainIssueAssignment::class;
  protected $issueAssignmentDataType = '';

  
  public function setIssueAssignment(GoogleCloudContactcenterinsightsV1mainIssueAssignment $issueAssignment)
  {
    $this->issueAssignment = $issueAssignment;
  }
  
  public function getIssueAssignment()
  {
    return $this->issueAssignment;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainIssueMatchData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainIssueMatchData');

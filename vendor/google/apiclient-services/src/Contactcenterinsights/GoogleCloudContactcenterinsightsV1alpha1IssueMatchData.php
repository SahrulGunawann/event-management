<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IssueMatchData extends \Google\Model
{
  protected $issueAssignmentType = GoogleCloudContactcenterinsightsV1alpha1IssueAssignment::class;
  protected $issueAssignmentDataType = '';

  
  public function setIssueAssignment(GoogleCloudContactcenterinsightsV1alpha1IssueAssignment $issueAssignment)
  {
    $this->issueAssignment = $issueAssignment;
  }
  
  public function getIssueAssignment()
  {
    return $this->issueAssignment;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IssueMatchData::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IssueMatchData');

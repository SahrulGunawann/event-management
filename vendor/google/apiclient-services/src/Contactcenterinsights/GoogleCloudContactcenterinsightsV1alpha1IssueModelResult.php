<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1IssueModelResult extends \Google\Collection
{
  protected $collection_key = 'issues';
  
  public $issueModel;
  protected $issuesType = GoogleCloudContactcenterinsightsV1alpha1IssueAssignment::class;
  protected $issuesDataType = 'array';

  
  public function setIssueModel($issueModel)
  {
    $this->issueModel = $issueModel;
  }
  
  public function getIssueModel()
  {
    return $this->issueModel;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1IssueModelResult::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1IssueModelResult');

<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainCreateIssueRequest extends \Google\Model
{
  protected $issueType = GoogleCloudContactcenterinsightsV1mainIssue::class;
  protected $issueDataType = '';
  
  public $parent;

  
  public function setIssue(GoogleCloudContactcenterinsightsV1mainIssue $issue)
  {
    $this->issue = $issue;
  }
  
  public function getIssue()
  {
    return $this->issue;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainCreateIssueRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainCreateIssueRequest');

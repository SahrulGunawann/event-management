<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1CreateIssueRequest extends \Google\Model
{
  protected $issueType = GoogleCloudContactcenterinsightsV1alpha1Issue::class;
  protected $issueDataType = '';
  
  public $parent;

  
  public function setIssue(GoogleCloudContactcenterinsightsV1alpha1Issue $issue)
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


class_alias(GoogleCloudContactcenterinsightsV1alpha1CreateIssueRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1CreateIssueRequest');

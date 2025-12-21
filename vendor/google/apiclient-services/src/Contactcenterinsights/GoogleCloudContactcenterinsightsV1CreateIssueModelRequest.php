<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1CreateIssueModelRequest extends \Google\Model
{
  protected $issueModelType = GoogleCloudContactcenterinsightsV1IssueModel::class;
  protected $issueModelDataType = '';
  
  public $parent;

  
  public function setIssueModel(GoogleCloudContactcenterinsightsV1IssueModel $issueModel)
  {
    $this->issueModel = $issueModel;
  }
  
  public function getIssueModel()
  {
    return $this->issueModel;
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


class_alias(GoogleCloudContactcenterinsightsV1CreateIssueModelRequest::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1CreateIssueModelRequest');

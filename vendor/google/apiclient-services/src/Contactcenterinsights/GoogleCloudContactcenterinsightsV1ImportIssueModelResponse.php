<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ImportIssueModelResponse extends \Google\Model
{
  protected $issueModelType = GoogleCloudContactcenterinsightsV1IssueModel::class;
  protected $issueModelDataType = '';

  
  public function setIssueModel(GoogleCloudContactcenterinsightsV1IssueModel $issueModel)
  {
    $this->issueModel = $issueModel;
  }
  
  public function getIssueModel()
  {
    return $this->issueModel;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ImportIssueModelResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ImportIssueModelResponse');

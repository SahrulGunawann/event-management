<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelResponse extends \Google\Model
{
  protected $issueModelType = GoogleCloudContactcenterinsightsV1alpha1IssueModel::class;
  protected $issueModelDataType = '';

  
  public function setIssueModel(GoogleCloudContactcenterinsightsV1alpha1IssueModel $issueModel)
  {
    $this->issueModel = $issueModel;
  }
  
  public function getIssueModel()
  {
    return $this->issueModel;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1ImportIssueModelResponse');

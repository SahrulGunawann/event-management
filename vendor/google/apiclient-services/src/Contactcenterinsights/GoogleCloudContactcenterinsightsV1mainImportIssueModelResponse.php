<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1mainImportIssueModelResponse extends \Google\Model
{
  protected $issueModelType = GoogleCloudContactcenterinsightsV1mainIssueModel::class;
  protected $issueModelDataType = '';

  
  public function setIssueModel(GoogleCloudContactcenterinsightsV1mainIssueModel $issueModel)
  {
    $this->issueModel = $issueModel;
  }
  
  public function getIssueModel()
  {
    return $this->issueModel;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1mainImportIssueModelResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1mainImportIssueModelResponse');

<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListIssueModelsResponse extends \Google\Collection
{
  protected $collection_key = 'issueModels';
  protected $issueModelsType = GoogleCloudContactcenterinsightsV1IssueModel::class;
  protected $issueModelsDataType = 'array';

  
  public function setIssueModels($issueModels)
  {
    $this->issueModels = $issueModels;
  }
  
  public function getIssueModels()
  {
    return $this->issueModels;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListIssueModelsResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListIssueModelsResponse');

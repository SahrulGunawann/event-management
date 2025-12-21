<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1ListIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'issues';
  protected $issuesType = GoogleCloudContactcenterinsightsV1Issue::class;
  protected $issuesDataType = 'array';

  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1ListIssuesResponse::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1ListIssuesResponse');

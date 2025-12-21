<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1JiraSource extends \Google\Collection
{
  protected $collection_key = 'jiraQueries';
  protected $jiraQueriesType = GoogleCloudAiplatformV1JiraSourceJiraQueries::class;
  protected $jiraQueriesDataType = 'array';

  
  public function setJiraQueries($jiraQueries)
  {
    $this->jiraQueries = $jiraQueries;
  }
  
  public function getJiraQueries()
  {
    return $this->jiraQueries;
  }
}


class_alias(GoogleCloudAiplatformV1JiraSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1JiraSource');

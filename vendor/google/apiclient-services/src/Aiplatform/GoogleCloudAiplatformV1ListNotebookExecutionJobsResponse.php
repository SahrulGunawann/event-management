<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListNotebookExecutionJobsResponse extends \Google\Collection
{
  protected $collection_key = 'notebookExecutionJobs';
  
  public $nextPageToken;
  protected $notebookExecutionJobsType = GoogleCloudAiplatformV1NotebookExecutionJob::class;
  protected $notebookExecutionJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotebookExecutionJobs($notebookExecutionJobs)
  {
    $this->notebookExecutionJobs = $notebookExecutionJobs;
  }
  
  public function getNotebookExecutionJobs()
  {
    return $this->notebookExecutionJobs;
  }
}


class_alias(GoogleCloudAiplatformV1ListNotebookExecutionJobsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListNotebookExecutionJobsResponse');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListNotebookRuntimesResponse extends \Google\Collection
{
  protected $collection_key = 'notebookRuntimes';
  
  public $nextPageToken;
  protected $notebookRuntimesType = GoogleCloudAiplatformV1NotebookRuntime::class;
  protected $notebookRuntimesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotebookRuntimes($notebookRuntimes)
  {
    $this->notebookRuntimes = $notebookRuntimes;
  }
  
  public function getNotebookRuntimes()
  {
    return $this->notebookRuntimes;
  }
}


class_alias(GoogleCloudAiplatformV1ListNotebookRuntimesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListNotebookRuntimesResponse');

<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListNotebookRuntimeTemplatesResponse extends \Google\Collection
{
  protected $collection_key = 'notebookRuntimeTemplates';
  
  public $nextPageToken;
  protected $notebookRuntimeTemplatesType = GoogleCloudAiplatformV1NotebookRuntimeTemplate::class;
  protected $notebookRuntimeTemplatesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setNotebookRuntimeTemplates($notebookRuntimeTemplates)
  {
    $this->notebookRuntimeTemplates = $notebookRuntimeTemplates;
  }
  
  public function getNotebookRuntimeTemplates()
  {
    return $this->notebookRuntimeTemplates;
  }
}


class_alias(GoogleCloudAiplatformV1ListNotebookRuntimeTemplatesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListNotebookRuntimeTemplatesResponse');

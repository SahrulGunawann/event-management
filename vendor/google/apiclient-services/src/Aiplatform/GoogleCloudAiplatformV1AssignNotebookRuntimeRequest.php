<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1AssignNotebookRuntimeRequest extends \Google\Model
{
  protected $notebookRuntimeType = GoogleCloudAiplatformV1NotebookRuntime::class;
  protected $notebookRuntimeDataType = '';
  
  public $notebookRuntimeId;
  
  public $notebookRuntimeTemplate;

  
  public function setNotebookRuntime(GoogleCloudAiplatformV1NotebookRuntime $notebookRuntime)
  {
    $this->notebookRuntime = $notebookRuntime;
  }
  
  public function getNotebookRuntime()
  {
    return $this->notebookRuntime;
  }
  
  public function setNotebookRuntimeId($notebookRuntimeId)
  {
    $this->notebookRuntimeId = $notebookRuntimeId;
  }
  
  public function getNotebookRuntimeId()
  {
    return $this->notebookRuntimeId;
  }
  
  public function setNotebookRuntimeTemplate($notebookRuntimeTemplate)
  {
    $this->notebookRuntimeTemplate = $notebookRuntimeTemplate;
  }
  
  public function getNotebookRuntimeTemplate()
  {
    return $this->notebookRuntimeTemplate;
  }
}


class_alias(GoogleCloudAiplatformV1AssignNotebookRuntimeRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1AssignNotebookRuntimeRequest');

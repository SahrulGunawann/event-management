<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookRuntimeTemplateRef extends \Google\Model
{
  
  public $notebookRuntimeTemplate;

  
  public function setNotebookRuntimeTemplate($notebookRuntimeTemplate)
  {
    $this->notebookRuntimeTemplate = $notebookRuntimeTemplate;
  }
  
  public function getNotebookRuntimeTemplate()
  {
    return $this->notebookRuntimeTemplate;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookRuntimeTemplateRef::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookRuntimeTemplateRef');

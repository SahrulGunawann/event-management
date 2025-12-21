<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateNotebookExecutionJobRequest extends \Google\Model
{
  protected $notebookExecutionJobType = GoogleCloudAiplatformV1NotebookExecutionJob::class;
  protected $notebookExecutionJobDataType = '';
  
  public $notebookExecutionJobId;
  
  public $parent;

  
  public function setNotebookExecutionJob(GoogleCloudAiplatformV1NotebookExecutionJob $notebookExecutionJob)
  {
    $this->notebookExecutionJob = $notebookExecutionJob;
  }
  
  public function getNotebookExecutionJob()
  {
    return $this->notebookExecutionJob;
  }
  
  public function setNotebookExecutionJobId($notebookExecutionJobId)
  {
    $this->notebookExecutionJobId = $notebookExecutionJobId;
  }
  
  public function getNotebookExecutionJobId()
  {
    return $this->notebookExecutionJobId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleCloudAiplatformV1CreateNotebookExecutionJobRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateNotebookExecutionJobRequest');

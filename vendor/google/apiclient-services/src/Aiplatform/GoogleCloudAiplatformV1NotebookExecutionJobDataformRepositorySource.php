<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookExecutionJobDataformRepositorySource extends \Google\Model
{
  
  public $commitSha;
  
  public $dataformRepositoryResourceName;

  
  public function setCommitSha($commitSha)
  {
    $this->commitSha = $commitSha;
  }
  
  public function getCommitSha()
  {
    return $this->commitSha;
  }
  
  public function setDataformRepositoryResourceName($dataformRepositoryResourceName)
  {
    $this->dataformRepositoryResourceName = $dataformRepositoryResourceName;
  }
  
  public function getDataformRepositoryResourceName()
  {
    return $this->dataformRepositoryResourceName;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookExecutionJobDataformRepositorySource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookExecutionJobDataformRepositorySource');

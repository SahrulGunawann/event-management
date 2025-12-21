<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreatePipelineJobRequest extends \Google\Model
{
  
  public $parent;
  protected $pipelineJobType = GoogleCloudAiplatformV1PipelineJob::class;
  protected $pipelineJobDataType = '';
  
  public $pipelineJobId;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setPipelineJob(GoogleCloudAiplatformV1PipelineJob $pipelineJob)
  {
    $this->pipelineJob = $pipelineJob;
  }
  
  public function getPipelineJob()
  {
    return $this->pipelineJob;
  }
  
  public function setPipelineJobId($pipelineJobId)
  {
    $this->pipelineJobId = $pipelineJobId;
  }
  
  public function getPipelineJobId()
  {
    return $this->pipelineJobId;
  }
}


class_alias(GoogleCloudAiplatformV1CreatePipelineJobRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreatePipelineJobRequest');

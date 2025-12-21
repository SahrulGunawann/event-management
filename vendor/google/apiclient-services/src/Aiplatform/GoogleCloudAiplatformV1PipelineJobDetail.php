<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineJobDetail extends \Google\Collection
{
  protected $collection_key = 'taskDetails';
  protected $pipelineContextType = GoogleCloudAiplatformV1Context::class;
  protected $pipelineContextDataType = '';
  protected $pipelineRunContextType = GoogleCloudAiplatformV1Context::class;
  protected $pipelineRunContextDataType = '';
  protected $taskDetailsType = GoogleCloudAiplatformV1PipelineTaskDetail::class;
  protected $taskDetailsDataType = 'array';

  
  public function setPipelineContext(GoogleCloudAiplatformV1Context $pipelineContext)
  {
    $this->pipelineContext = $pipelineContext;
  }
  
  public function getPipelineContext()
  {
    return $this->pipelineContext;
  }
  
  public function setPipelineRunContext(GoogleCloudAiplatformV1Context $pipelineRunContext)
  {
    $this->pipelineRunContext = $pipelineRunContext;
  }
  
  public function getPipelineRunContext()
  {
    return $this->pipelineRunContext;
  }
  
  public function setTaskDetails($taskDetails)
  {
    $this->taskDetails = $taskDetails;
  }
  
  public function getTaskDetails()
  {
    return $this->taskDetails;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineJobDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineJobDetail');

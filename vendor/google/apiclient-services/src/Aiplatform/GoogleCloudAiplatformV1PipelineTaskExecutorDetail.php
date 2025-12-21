<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PipelineTaskExecutorDetail extends \Google\Model
{
  protected $containerDetailType = GoogleCloudAiplatformV1PipelineTaskExecutorDetailContainerDetail::class;
  protected $containerDetailDataType = '';
  protected $customJobDetailType = GoogleCloudAiplatformV1PipelineTaskExecutorDetailCustomJobDetail::class;
  protected $customJobDetailDataType = '';

  
  public function setContainerDetail(GoogleCloudAiplatformV1PipelineTaskExecutorDetailContainerDetail $containerDetail)
  {
    $this->containerDetail = $containerDetail;
  }
  
  public function getContainerDetail()
  {
    return $this->containerDetail;
  }
  
  public function setCustomJobDetail(GoogleCloudAiplatformV1PipelineTaskExecutorDetailCustomJobDetail $customJobDetail)
  {
    $this->customJobDetail = $customJobDetail;
  }
  
  public function getCustomJobDetail()
  {
    return $this->customJobDetail;
  }
}


class_alias(GoogleCloudAiplatformV1PipelineTaskExecutorDetail::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PipelineTaskExecutorDetail');

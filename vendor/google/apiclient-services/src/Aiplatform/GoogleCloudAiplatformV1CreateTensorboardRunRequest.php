<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateTensorboardRunRequest extends \Google\Model
{
  
  public $parent;
  protected $tensorboardRunType = GoogleCloudAiplatformV1TensorboardRun::class;
  protected $tensorboardRunDataType = '';
  
  public $tensorboardRunId;

  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setTensorboardRun(GoogleCloudAiplatformV1TensorboardRun $tensorboardRun)
  {
    $this->tensorboardRun = $tensorboardRun;
  }
  
  public function getTensorboardRun()
  {
    return $this->tensorboardRun;
  }
  
  public function setTensorboardRunId($tensorboardRunId)
  {
    $this->tensorboardRunId = $tensorboardRunId;
  }
  
  public function getTensorboardRunId()
  {
    return $this->tensorboardRunId;
  }
}


class_alias(GoogleCloudAiplatformV1CreateTensorboardRunRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateTensorboardRunRequest');

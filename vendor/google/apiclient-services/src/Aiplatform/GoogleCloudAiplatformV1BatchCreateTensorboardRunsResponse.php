<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchCreateTensorboardRunsResponse extends \Google\Collection
{
  protected $collection_key = 'tensorboardRuns';
  protected $tensorboardRunsType = GoogleCloudAiplatformV1TensorboardRun::class;
  protected $tensorboardRunsDataType = 'array';

  
  public function setTensorboardRuns($tensorboardRuns)
  {
    $this->tensorboardRuns = $tensorboardRuns;
  }
  
  public function getTensorboardRuns()
  {
    return $this->tensorboardRuns;
  }
}


class_alias(GoogleCloudAiplatformV1BatchCreateTensorboardRunsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchCreateTensorboardRunsResponse');

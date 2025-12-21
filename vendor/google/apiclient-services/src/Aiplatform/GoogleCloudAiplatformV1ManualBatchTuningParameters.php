<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ManualBatchTuningParameters extends \Google\Model
{
  
  public $batchSize;

  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
}


class_alias(GoogleCloudAiplatformV1ManualBatchTuningParameters::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ManualBatchTuningParameters');

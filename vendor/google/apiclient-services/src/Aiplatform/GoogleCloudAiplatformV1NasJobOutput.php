<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJobOutput extends \Google\Model
{
  protected $multiTrialJobOutputType = GoogleCloudAiplatformV1NasJobOutputMultiTrialJobOutput::class;
  protected $multiTrialJobOutputDataType = '';

  
  public function setMultiTrialJobOutput(GoogleCloudAiplatformV1NasJobOutputMultiTrialJobOutput $multiTrialJobOutput)
  {
    $this->multiTrialJobOutput = $multiTrialJobOutput;
  }
  
  public function getMultiTrialJobOutput()
  {
    return $this->multiTrialJobOutput;
  }
}


class_alias(GoogleCloudAiplatformV1NasJobOutput::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJobOutput');

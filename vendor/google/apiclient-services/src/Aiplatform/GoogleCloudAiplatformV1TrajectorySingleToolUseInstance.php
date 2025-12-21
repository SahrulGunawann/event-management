<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectorySingleToolUseInstance extends \Google\Model
{
  protected $predictedTrajectoryType = GoogleCloudAiplatformV1Trajectory::class;
  protected $predictedTrajectoryDataType = '';

  
  public function setPredictedTrajectory(GoogleCloudAiplatformV1Trajectory $predictedTrajectory)
  {
    $this->predictedTrajectory = $predictedTrajectory;
  }
  
  public function getPredictedTrajectory()
  {
    return $this->predictedTrajectory;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectorySingleToolUseInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectorySingleToolUseInstance');

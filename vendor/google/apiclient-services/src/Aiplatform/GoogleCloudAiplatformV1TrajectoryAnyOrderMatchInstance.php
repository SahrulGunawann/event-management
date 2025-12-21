<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInstance extends \Google\Model
{
  protected $predictedTrajectoryType = GoogleCloudAiplatformV1Trajectory::class;
  protected $predictedTrajectoryDataType = '';
  protected $referenceTrajectoryType = GoogleCloudAiplatformV1Trajectory::class;
  protected $referenceTrajectoryDataType = '';

  
  public function setPredictedTrajectory(GoogleCloudAiplatformV1Trajectory $predictedTrajectory)
  {
    $this->predictedTrajectory = $predictedTrajectory;
  }
  
  public function getPredictedTrajectory()
  {
    return $this->predictedTrajectory;
  }
  
  public function setReferenceTrajectory(GoogleCloudAiplatformV1Trajectory $referenceTrajectory)
  {
    $this->referenceTrajectory = $referenceTrajectory;
  }
  
  public function getReferenceTrajectory()
  {
    return $this->referenceTrajectory;
  }
}


class_alias(GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInstance::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrajectoryAnyOrderMatchInstance');

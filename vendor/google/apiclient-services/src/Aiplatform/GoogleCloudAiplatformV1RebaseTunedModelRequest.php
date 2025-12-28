<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RebaseTunedModelRequest extends \Google\Model
{
  protected $artifactDestinationType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $artifactDestinationDataType = '';
  
  public $deployToSameEndpoint;
  protected $tunedModelRefType = GoogleCloudAiplatformV1TunedModelRef::class;
  protected $tunedModelRefDataType = '';
  protected $tuningJobType = GoogleCloudAiplatformV1TuningJob::class;
  protected $tuningJobDataType = '';

  
  public function setArtifactDestination(GoogleCloudAiplatformV1GcsDestination $artifactDestination)
  {
    $this->artifactDestination = $artifactDestination;
  }
  
  public function getArtifactDestination()
  {
    return $this->artifactDestination;
  }
  
  public function setDeployToSameEndpoint($deployToSameEndpoint)
  {
    $this->deployToSameEndpoint = $deployToSameEndpoint;
  }
  
  public function getDeployToSameEndpoint()
  {
    return $this->deployToSameEndpoint;
  }
  
  public function setTunedModelRef(GoogleCloudAiplatformV1TunedModelRef $tunedModelRef)
  {
    $this->tunedModelRef = $tunedModelRef;
  }
  
  public function getTunedModelRef()
  {
    return $this->tunedModelRef;
  }
  
  public function setTuningJob(GoogleCloudAiplatformV1TuningJob $tuningJob)
  {
    $this->tuningJob = $tuningJob;
  }
  
  public function getTuningJob()
  {
    return $this->tuningJob;
  }
}


class_alias(GoogleCloudAiplatformV1RebaseTunedModelRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RebaseTunedModelRequest');

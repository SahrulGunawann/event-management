<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1UnmanagedContainerModel extends \Google\Model
{
  
  public $artifactUri;
  protected $containerSpecType = GoogleCloudAiplatformV1ModelContainerSpec::class;
  protected $containerSpecDataType = '';
  protected $predictSchemataType = GoogleCloudAiplatformV1PredictSchemata::class;
  protected $predictSchemataDataType = '';

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setContainerSpec(GoogleCloudAiplatformV1ModelContainerSpec $containerSpec)
  {
    $this->containerSpec = $containerSpec;
  }
  
  public function getContainerSpec()
  {
    return $this->containerSpec;
  }
  
  public function setPredictSchemata(GoogleCloudAiplatformV1PredictSchemata $predictSchemata)
  {
    $this->predictSchemata = $predictSchemata;
  }
  
  public function getPredictSchemata()
  {
    return $this->predictSchemata;
  }
}


class_alias(GoogleCloudAiplatformV1UnmanagedContainerModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1UnmanagedContainerModel');

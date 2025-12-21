<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModelCallToActionDeploy extends \Google\Model
{
  
  public $artifactUri;
  protected $automaticResourcesType = GoogleCloudAiplatformV1AutomaticResources::class;
  protected $automaticResourcesDataType = '';
  protected $containerSpecType = GoogleCloudAiplatformV1ModelContainerSpec::class;
  protected $containerSpecDataType = '';
  protected $dedicatedResourcesType = GoogleCloudAiplatformV1DedicatedResources::class;
  protected $dedicatedResourcesDataType = '';
  protected $deployMetadataType = GoogleCloudAiplatformV1PublisherModelCallToActionDeployDeployMetadata::class;
  protected $deployMetadataDataType = '';
  
  public $deployTaskName;
  protected $largeModelReferenceType = GoogleCloudAiplatformV1LargeModelReference::class;
  protected $largeModelReferenceDataType = '';
  
  public $modelDisplayName;
  
  public $publicArtifactUri;
  
  public $sharedResources;
  
  public $title;

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setAutomaticResources(GoogleCloudAiplatformV1AutomaticResources $automaticResources)
  {
    $this->automaticResources = $automaticResources;
  }
  
  public function getAutomaticResources()
  {
    return $this->automaticResources;
  }
  
  public function setContainerSpec(GoogleCloudAiplatformV1ModelContainerSpec $containerSpec)
  {
    $this->containerSpec = $containerSpec;
  }
  
  public function getContainerSpec()
  {
    return $this->containerSpec;
  }
  
  public function setDedicatedResources(GoogleCloudAiplatformV1DedicatedResources $dedicatedResources)
  {
    $this->dedicatedResources = $dedicatedResources;
  }
  
  public function getDedicatedResources()
  {
    return $this->dedicatedResources;
  }
  
  public function setDeployMetadata(GoogleCloudAiplatformV1PublisherModelCallToActionDeployDeployMetadata $deployMetadata)
  {
    $this->deployMetadata = $deployMetadata;
  }
  
  public function getDeployMetadata()
  {
    return $this->deployMetadata;
  }
  
  public function setDeployTaskName($deployTaskName)
  {
    $this->deployTaskName = $deployTaskName;
  }
  
  public function getDeployTaskName()
  {
    return $this->deployTaskName;
  }
  
  public function setLargeModelReference(GoogleCloudAiplatformV1LargeModelReference $largeModelReference)
  {
    $this->largeModelReference = $largeModelReference;
  }
  
  public function getLargeModelReference()
  {
    return $this->largeModelReference;
  }
  
  public function setModelDisplayName($modelDisplayName)
  {
    $this->modelDisplayName = $modelDisplayName;
  }
  
  public function getModelDisplayName()
  {
    return $this->modelDisplayName;
  }
  
  public function setPublicArtifactUri($publicArtifactUri)
  {
    $this->publicArtifactUri = $publicArtifactUri;
  }
  
  public function getPublicArtifactUri()
  {
    return $this->publicArtifactUri;
  }
  
  public function setSharedResources($sharedResources)
  {
    $this->sharedResources = $sharedResources;
  }
  
  public function getSharedResources()
  {
    return $this->sharedResources;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModelCallToActionDeploy::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModelCallToActionDeploy');

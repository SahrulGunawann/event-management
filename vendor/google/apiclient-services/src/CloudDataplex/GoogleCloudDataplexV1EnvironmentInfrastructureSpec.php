<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EnvironmentInfrastructureSpec extends \Google\Model
{
  protected $computeType = GoogleCloudDataplexV1EnvironmentInfrastructureSpecComputeResources::class;
  protected $computeDataType = '';
  protected $osImageType = GoogleCloudDataplexV1EnvironmentInfrastructureSpecOsImageRuntime::class;
  protected $osImageDataType = '';

  
  public function setCompute(GoogleCloudDataplexV1EnvironmentInfrastructureSpecComputeResources $compute)
  {
    $this->compute = $compute;
  }
  
  public function getCompute()
  {
    return $this->compute;
  }
  
  public function setOsImage(GoogleCloudDataplexV1EnvironmentInfrastructureSpecOsImageRuntime $osImage)
  {
    $this->osImage = $osImage;
  }
  
  public function getOsImage()
  {
    return $this->osImage;
  }
}


class_alias(GoogleCloudDataplexV1EnvironmentInfrastructureSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EnvironmentInfrastructureSpec');

<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskInfrastructureSpec extends \Google\Model
{
  protected $batchType = GoogleCloudDataplexV1TaskInfrastructureSpecBatchComputeResources::class;
  protected $batchDataType = '';
  protected $containerImageType = GoogleCloudDataplexV1TaskInfrastructureSpecContainerImageRuntime::class;
  protected $containerImageDataType = '';
  protected $vpcNetworkType = GoogleCloudDataplexV1TaskInfrastructureSpecVpcNetwork::class;
  protected $vpcNetworkDataType = '';

  
  public function setBatch(GoogleCloudDataplexV1TaskInfrastructureSpecBatchComputeResources $batch)
  {
    $this->batch = $batch;
  }
  
  public function getBatch()
  {
    return $this->batch;
  }
  
  public function setContainerImage(GoogleCloudDataplexV1TaskInfrastructureSpecContainerImageRuntime $containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setVpcNetwork(GoogleCloudDataplexV1TaskInfrastructureSpecVpcNetwork $vpcNetwork)
  {
    $this->vpcNetwork = $vpcNetwork;
  }
  
  public function getVpcNetwork()
  {
    return $this->vpcNetwork;
  }
}


class_alias(GoogleCloudDataplexV1TaskInfrastructureSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskInfrastructureSpec');

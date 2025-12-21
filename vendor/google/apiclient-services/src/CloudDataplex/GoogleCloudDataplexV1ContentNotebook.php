<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ContentNotebook extends \Google\Model
{
  
  public const KERNEL_TYPE_KERNEL_TYPE_UNSPECIFIED = 'KERNEL_TYPE_UNSPECIFIED';
  
  public const KERNEL_TYPE_PYTHON3 = 'PYTHON3';
  
  public $kernelType;

  
  public function setKernelType($kernelType)
  {
    $this->kernelType = $kernelType;
  }
  
  public function getKernelType()
  {
    return $this->kernelType;
  }
}


class_alias(GoogleCloudDataplexV1ContentNotebook::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ContentNotebook');

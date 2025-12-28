<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookExecutionJobCustomEnvironmentSpec extends \Google\Model
{
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  protected $networkSpecType = GoogleCloudAiplatformV1NetworkSpec::class;
  protected $networkSpecDataType = '';
  protected $persistentDiskSpecType = GoogleCloudAiplatformV1PersistentDiskSpec::class;
  protected $persistentDiskSpecDataType = '';

  
  public function setMachineSpec(GoogleCloudAiplatformV1MachineSpec $machineSpec)
  {
    $this->machineSpec = $machineSpec;
  }
  
  public function getMachineSpec()
  {
    return $this->machineSpec;
  }
  
  public function setNetworkSpec(GoogleCloudAiplatformV1NetworkSpec $networkSpec)
  {
    $this->networkSpec = $networkSpec;
  }
  
  public function getNetworkSpec()
  {
    return $this->networkSpec;
  }
  
  public function setPersistentDiskSpec(GoogleCloudAiplatformV1PersistentDiskSpec $persistentDiskSpec)
  {
    $this->persistentDiskSpec = $persistentDiskSpec;
  }
  
  public function getPersistentDiskSpec()
  {
    return $this->persistentDiskSpec;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookExecutionJobCustomEnvironmentSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookExecutionJobCustomEnvironmentSpec');

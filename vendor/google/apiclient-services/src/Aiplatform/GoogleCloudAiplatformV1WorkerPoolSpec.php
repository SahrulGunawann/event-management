<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1WorkerPoolSpec extends \Google\Collection
{
  protected $collection_key = 'nfsMounts';
  protected $containerSpecType = GoogleCloudAiplatformV1ContainerSpec::class;
  protected $containerSpecDataType = '';
  protected $diskSpecType = GoogleCloudAiplatformV1DiskSpec::class;
  protected $diskSpecDataType = '';
  protected $lustreMountsType = GoogleCloudAiplatformV1LustreMount::class;
  protected $lustreMountsDataType = 'array';
  protected $machineSpecType = GoogleCloudAiplatformV1MachineSpec::class;
  protected $machineSpecDataType = '';
  protected $nfsMountsType = GoogleCloudAiplatformV1NfsMount::class;
  protected $nfsMountsDataType = 'array';
  protected $pythonPackageSpecType = GoogleCloudAiplatformV1PythonPackageSpec::class;
  protected $pythonPackageSpecDataType = '';
  
  public $replicaCount;

  
  public function setContainerSpec(GoogleCloudAiplatformV1ContainerSpec $containerSpec)
  {
    $this->containerSpec = $containerSpec;
  }
  
  public function getContainerSpec()
  {
    return $this->containerSpec;
  }
  
  public function setDiskSpec(GoogleCloudAiplatformV1DiskSpec $diskSpec)
  {
    $this->diskSpec = $diskSpec;
  }
  
  public function getDiskSpec()
  {
    return $this->diskSpec;
  }
  
  public function setLustreMounts($lustreMounts)
  {
    $this->lustreMounts = $lustreMounts;
  }
  
  public function getLustreMounts()
  {
    return $this->lustreMounts;
  }
  
  public function setMachineSpec(GoogleCloudAiplatformV1MachineSpec $machineSpec)
  {
    $this->machineSpec = $machineSpec;
  }
  
  public function getMachineSpec()
  {
    return $this->machineSpec;
  }
  
  public function setNfsMounts($nfsMounts)
  {
    $this->nfsMounts = $nfsMounts;
  }
  
  public function getNfsMounts()
  {
    return $this->nfsMounts;
  }
  
  public function setPythonPackageSpec(GoogleCloudAiplatformV1PythonPackageSpec $pythonPackageSpec)
  {
    $this->pythonPackageSpec = $pythonPackageSpec;
  }
  
  public function getPythonPackageSpec()
  {
    return $this->pythonPackageSpec;
  }
  
  public function setReplicaCount($replicaCount)
  {
    $this->replicaCount = $replicaCount;
  }
  
  public function getReplicaCount()
  {
    return $this->replicaCount;
  }
}


class_alias(GoogleCloudAiplatformV1WorkerPoolSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1WorkerPoolSpec');

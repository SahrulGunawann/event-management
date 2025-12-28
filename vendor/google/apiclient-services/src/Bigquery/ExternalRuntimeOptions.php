<?php


namespace Google\Service\Bigquery;

class ExternalRuntimeOptions extends \Google\Model
{
  
  public $containerCpu;
  
  public $containerMemory;
  
  public $maxBatchingRows;
  
  public $runtimeConnection;
  
  public $runtimeVersion;

  public function setContainerCpu($containerCpu)
  {
    $this->containerCpu = $containerCpu;
  }
  public function getContainerCpu()
  {
    return $this->containerCpu;
  }
  
  public function setContainerMemory($containerMemory)
  {
    $this->containerMemory = $containerMemory;
  }
  
  public function getContainerMemory()
  {
    return $this->containerMemory;
  }
  
  public function setMaxBatchingRows($maxBatchingRows)
  {
    $this->maxBatchingRows = $maxBatchingRows;
  }
  
  public function getMaxBatchingRows()
  {
    return $this->maxBatchingRows;
  }
  
  public function setRuntimeConnection($runtimeConnection)
  {
    $this->runtimeConnection = $runtimeConnection;
  }
  
  public function getRuntimeConnection()
  {
    return $this->runtimeConnection;
  }
  
  public function setRuntimeVersion($runtimeVersion)
  {
    $this->runtimeVersion = $runtimeVersion;
  }
  
  public function getRuntimeVersion()
  {
    return $this->runtimeVersion;
  }
}


class_alias(ExternalRuntimeOptions::class, 'Google_Service_Bigquery_ExternalRuntimeOptions');

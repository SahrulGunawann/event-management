<?php


namespace Google\Service\GKEOnPrem;

class VmwareNodeConfig extends \Google\Collection
{
  protected $collection_key = 'taints';
  
  public $bootDiskSizeGb;
  
  public $cpus;
  
  public $enableLoadBalancer;
  
  public $image;
  
  public $imageType;
  
  public $labels;
  
  public $memoryMb;
  
  public $replicas;
  protected $taintsType = NodeTaint::class;
  protected $taintsDataType = 'array';
  protected $vsphereConfigType = VmwareVsphereConfig::class;
  protected $vsphereConfigDataType = '';

  
  public function setBootDiskSizeGb($bootDiskSizeGb)
  {
    $this->bootDiskSizeGb = $bootDiskSizeGb;
  }
  
  public function getBootDiskSizeGb()
  {
    return $this->bootDiskSizeGb;
  }
  
  public function setCpus($cpus)
  {
    $this->cpus = $cpus;
  }
  
  public function getCpus()
  {
    return $this->cpus;
  }
  
  public function setEnableLoadBalancer($enableLoadBalancer)
  {
    $this->enableLoadBalancer = $enableLoadBalancer;
  }
  
  public function getEnableLoadBalancer()
  {
    return $this->enableLoadBalancer;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setImageType($imageType)
  {
    $this->imageType = $imageType;
  }
  
  public function getImageType()
  {
    return $this->imageType;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setTaints($taints)
  {
    $this->taints = $taints;
  }
  
  public function getTaints()
  {
    return $this->taints;
  }
  
  public function setVsphereConfig(VmwareVsphereConfig $vsphereConfig)
  {
    $this->vsphereConfig = $vsphereConfig;
  }
  
  public function getVsphereConfig()
  {
    return $this->vsphereConfig;
  }
}


class_alias(VmwareNodeConfig::class, 'Google_Service_GKEOnPrem_VmwareNodeConfig');

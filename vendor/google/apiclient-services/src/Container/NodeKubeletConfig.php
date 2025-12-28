<?php


namespace Google\Service\Container;

class NodeKubeletConfig extends \Google\Collection
{
  protected $collection_key = 'allowedUnsafeSysctls';
  
  public $allowedUnsafeSysctls;
  
  public $containerLogMaxFiles;
  
  public $containerLogMaxSize;
  
  public $cpuCfsQuota;
  
  public $cpuCfsQuotaPeriod;
  
  public $cpuManagerPolicy;
  
  public $evictionMaxPodGracePeriodSeconds;
  protected $evictionMinimumReclaimType = EvictionMinimumReclaim::class;
  protected $evictionMinimumReclaimDataType = '';
  protected $evictionSoftType = EvictionSignals::class;
  protected $evictionSoftDataType = '';
  protected $evictionSoftGracePeriodType = EvictionGracePeriod::class;
  protected $evictionSoftGracePeriodDataType = '';
  
  public $imageGcHighThresholdPercent;
  
  public $imageGcLowThresholdPercent;
  
  public $imageMaximumGcAge;
  
  public $imageMinimumGcAge;
  
  public $insecureKubeletReadonlyPortEnabled;
  
  public $maxParallelImagePulls;
  protected $memoryManagerType = MemoryManager::class;
  protected $memoryManagerDataType = '';
  
  public $podPidsLimit;
  
  public $singleProcessOomKill;
  protected $topologyManagerType = TopologyManager::class;
  protected $topologyManagerDataType = '';

  
  public function setAllowedUnsafeSysctls($allowedUnsafeSysctls)
  {
    $this->allowedUnsafeSysctls = $allowedUnsafeSysctls;
  }
  
  public function getAllowedUnsafeSysctls()
  {
    return $this->allowedUnsafeSysctls;
  }
  
  public function setContainerLogMaxFiles($containerLogMaxFiles)
  {
    $this->containerLogMaxFiles = $containerLogMaxFiles;
  }
  
  public function getContainerLogMaxFiles()
  {
    return $this->containerLogMaxFiles;
  }
  
  public function setContainerLogMaxSize($containerLogMaxSize)
  {
    $this->containerLogMaxSize = $containerLogMaxSize;
  }
  
  public function getContainerLogMaxSize()
  {
    return $this->containerLogMaxSize;
  }
  
  public function setCpuCfsQuota($cpuCfsQuota)
  {
    $this->cpuCfsQuota = $cpuCfsQuota;
  }
  
  public function getCpuCfsQuota()
  {
    return $this->cpuCfsQuota;
  }
  
  public function setCpuCfsQuotaPeriod($cpuCfsQuotaPeriod)
  {
    $this->cpuCfsQuotaPeriod = $cpuCfsQuotaPeriod;
  }
  
  public function getCpuCfsQuotaPeriod()
  {
    return $this->cpuCfsQuotaPeriod;
  }
  
  public function setCpuManagerPolicy($cpuManagerPolicy)
  {
    $this->cpuManagerPolicy = $cpuManagerPolicy;
  }
  
  public function getCpuManagerPolicy()
  {
    return $this->cpuManagerPolicy;
  }
  
  public function setEvictionMaxPodGracePeriodSeconds($evictionMaxPodGracePeriodSeconds)
  {
    $this->evictionMaxPodGracePeriodSeconds = $evictionMaxPodGracePeriodSeconds;
  }
  
  public function getEvictionMaxPodGracePeriodSeconds()
  {
    return $this->evictionMaxPodGracePeriodSeconds;
  }
  
  public function setEvictionMinimumReclaim(EvictionMinimumReclaim $evictionMinimumReclaim)
  {
    $this->evictionMinimumReclaim = $evictionMinimumReclaim;
  }
  
  public function getEvictionMinimumReclaim()
  {
    return $this->evictionMinimumReclaim;
  }
  
  public function setEvictionSoft(EvictionSignals $evictionSoft)
  {
    $this->evictionSoft = $evictionSoft;
  }
  
  public function getEvictionSoft()
  {
    return $this->evictionSoft;
  }
  
  public function setEvictionSoftGracePeriod(EvictionGracePeriod $evictionSoftGracePeriod)
  {
    $this->evictionSoftGracePeriod = $evictionSoftGracePeriod;
  }
  
  public function getEvictionSoftGracePeriod()
  {
    return $this->evictionSoftGracePeriod;
  }
  
  public function setImageGcHighThresholdPercent($imageGcHighThresholdPercent)
  {
    $this->imageGcHighThresholdPercent = $imageGcHighThresholdPercent;
  }
  
  public function getImageGcHighThresholdPercent()
  {
    return $this->imageGcHighThresholdPercent;
  }
  
  public function setImageGcLowThresholdPercent($imageGcLowThresholdPercent)
  {
    $this->imageGcLowThresholdPercent = $imageGcLowThresholdPercent;
  }
  
  public function getImageGcLowThresholdPercent()
  {
    return $this->imageGcLowThresholdPercent;
  }
  
  public function setImageMaximumGcAge($imageMaximumGcAge)
  {
    $this->imageMaximumGcAge = $imageMaximumGcAge;
  }
  
  public function getImageMaximumGcAge()
  {
    return $this->imageMaximumGcAge;
  }
  
  public function setImageMinimumGcAge($imageMinimumGcAge)
  {
    $this->imageMinimumGcAge = $imageMinimumGcAge;
  }
  
  public function getImageMinimumGcAge()
  {
    return $this->imageMinimumGcAge;
  }
  
  public function setInsecureKubeletReadonlyPortEnabled($insecureKubeletReadonlyPortEnabled)
  {
    $this->insecureKubeletReadonlyPortEnabled = $insecureKubeletReadonlyPortEnabled;
  }
  
  public function getInsecureKubeletReadonlyPortEnabled()
  {
    return $this->insecureKubeletReadonlyPortEnabled;
  }
  
  public function setMaxParallelImagePulls($maxParallelImagePulls)
  {
    $this->maxParallelImagePulls = $maxParallelImagePulls;
  }
  
  public function getMaxParallelImagePulls()
  {
    return $this->maxParallelImagePulls;
  }
  
  public function setMemoryManager(MemoryManager $memoryManager)
  {
    $this->memoryManager = $memoryManager;
  }
  
  public function getMemoryManager()
  {
    return $this->memoryManager;
  }
  
  public function setPodPidsLimit($podPidsLimit)
  {
    $this->podPidsLimit = $podPidsLimit;
  }
  
  public function getPodPidsLimit()
  {
    return $this->podPidsLimit;
  }
  
  public function setSingleProcessOomKill($singleProcessOomKill)
  {
    $this->singleProcessOomKill = $singleProcessOomKill;
  }
  
  public function getSingleProcessOomKill()
  {
    return $this->singleProcessOomKill;
  }
  
  public function setTopologyManager(TopologyManager $topologyManager)
  {
    $this->topologyManager = $topologyManager;
  }
  
  public function getTopologyManager()
  {
    return $this->topologyManager;
  }
}


class_alias(NodeKubeletConfig::class, 'Google_Service_Container_NodeKubeletConfig');

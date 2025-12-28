<?php


namespace Google\Service\Container;

class LinuxNodeConfig extends \Google\Model
{
  
  public const CGROUP_MODE_CGROUP_MODE_UNSPECIFIED = 'CGROUP_MODE_UNSPECIFIED';
  
  public const CGROUP_MODE_CGROUP_MODE_V1 = 'CGROUP_MODE_V1';
  
  public const CGROUP_MODE_CGROUP_MODE_V2 = 'CGROUP_MODE_V2';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_UNSPECIFIED = 'TRANSPARENT_HUGEPAGE_DEFRAG_UNSPECIFIED';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_ALWAYS = 'TRANSPARENT_HUGEPAGE_DEFRAG_ALWAYS';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_DEFER = 'TRANSPARENT_HUGEPAGE_DEFRAG_DEFER';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_DEFER_WITH_MADVISE = 'TRANSPARENT_HUGEPAGE_DEFRAG_DEFER_WITH_MADVISE';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_MADVISE = 'TRANSPARENT_HUGEPAGE_DEFRAG_MADVISE';
  
  public const TRANSPARENT_HUGEPAGE_DEFRAG_TRANSPARENT_HUGEPAGE_DEFRAG_NEVER = 'TRANSPARENT_HUGEPAGE_DEFRAG_NEVER';
  
  public const TRANSPARENT_HUGEPAGE_ENABLED_TRANSPARENT_HUGEPAGE_ENABLED_UNSPECIFIED = 'TRANSPARENT_HUGEPAGE_ENABLED_UNSPECIFIED';
  
  public const TRANSPARENT_HUGEPAGE_ENABLED_TRANSPARENT_HUGEPAGE_ENABLED_ALWAYS = 'TRANSPARENT_HUGEPAGE_ENABLED_ALWAYS';
  
  public const TRANSPARENT_HUGEPAGE_ENABLED_TRANSPARENT_HUGEPAGE_ENABLED_MADVISE = 'TRANSPARENT_HUGEPAGE_ENABLED_MADVISE';
  
  public const TRANSPARENT_HUGEPAGE_ENABLED_TRANSPARENT_HUGEPAGE_ENABLED_NEVER = 'TRANSPARENT_HUGEPAGE_ENABLED_NEVER';
  
  public $cgroupMode;
  protected $hugepagesType = HugepagesConfig::class;
  protected $hugepagesDataType = '';
  protected $nodeKernelModuleLoadingType = NodeKernelModuleLoading::class;
  protected $nodeKernelModuleLoadingDataType = '';
  
  public $sysctls;
  
  public $transparentHugepageDefrag;
  
  public $transparentHugepageEnabled;

  
  public function setCgroupMode($cgroupMode)
  {
    $this->cgroupMode = $cgroupMode;
  }
  
  public function getCgroupMode()
  {
    return $this->cgroupMode;
  }
  
  public function setHugepages(HugepagesConfig $hugepages)
  {
    $this->hugepages = $hugepages;
  }
  
  public function getHugepages()
  {
    return $this->hugepages;
  }
  
  public function setNodeKernelModuleLoading(NodeKernelModuleLoading $nodeKernelModuleLoading)
  {
    $this->nodeKernelModuleLoading = $nodeKernelModuleLoading;
  }
  
  public function getNodeKernelModuleLoading()
  {
    return $this->nodeKernelModuleLoading;
  }
  
  public function setSysctls($sysctls)
  {
    $this->sysctls = $sysctls;
  }
  
  public function getSysctls()
  {
    return $this->sysctls;
  }
  
  public function setTransparentHugepageDefrag($transparentHugepageDefrag)
  {
    $this->transparentHugepageDefrag = $transparentHugepageDefrag;
  }
  
  public function getTransparentHugepageDefrag()
  {
    return $this->transparentHugepageDefrag;
  }
  
  public function setTransparentHugepageEnabled($transparentHugepageEnabled)
  {
    $this->transparentHugepageEnabled = $transparentHugepageEnabled;
  }
  
  public function getTransparentHugepageEnabled()
  {
    return $this->transparentHugepageEnabled;
  }
}


class_alias(LinuxNodeConfig::class, 'Google_Service_Container_LinuxNodeConfig');

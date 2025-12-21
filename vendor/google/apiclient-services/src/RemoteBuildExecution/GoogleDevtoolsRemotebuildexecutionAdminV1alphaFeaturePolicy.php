<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicy extends \Google\Model
{
  protected $containerImageSourcesType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $containerImageSourcesDataType = '';
  protected $dockerAddCapabilitiesType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerAddCapabilitiesDataType = '';
  protected $dockerChrootPathType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerChrootPathDataType = '';
  protected $dockerNetworkType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerNetworkDataType = '';
  protected $dockerPrivilegedType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerPrivilegedDataType = '';
  protected $dockerRunAsRootType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerRunAsRootDataType = '';
  protected $dockerRuntimeType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerRuntimeDataType = '';
  protected $dockerSiblingContainersType = GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature::class;
  protected $dockerSiblingContainersDataType = '';
  public $linuxIsolation;

  
  public function setContainerImageSources(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $containerImageSources)
  {
    $this->containerImageSources = $containerImageSources;
  }
  
  public function getContainerImageSources()
  {
    return $this->containerImageSources;
  }
  
  public function setDockerAddCapabilities(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerAddCapabilities)
  {
    $this->dockerAddCapabilities = $dockerAddCapabilities;
  }
  
  public function getDockerAddCapabilities()
  {
    return $this->dockerAddCapabilities;
  }
  
  public function setDockerChrootPath(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerChrootPath)
  {
    $this->dockerChrootPath = $dockerChrootPath;
  }
  
  public function getDockerChrootPath()
  {
    return $this->dockerChrootPath;
  }
  
  public function setDockerNetwork(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerNetwork)
  {
    $this->dockerNetwork = $dockerNetwork;
  }
  
  public function getDockerNetwork()
  {
    return $this->dockerNetwork;
  }
  
  public function setDockerPrivileged(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerPrivileged)
  {
    $this->dockerPrivileged = $dockerPrivileged;
  }
  
  public function getDockerPrivileged()
  {
    return $this->dockerPrivileged;
  }
  
  public function setDockerRunAsRoot(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerRunAsRoot)
  {
    $this->dockerRunAsRoot = $dockerRunAsRoot;
  }
  
  public function getDockerRunAsRoot()
  {
    return $this->dockerRunAsRoot;
  }
  
  public function setDockerRuntime(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerRuntime)
  {
    $this->dockerRuntime = $dockerRuntime;
  }
  
  public function getDockerRuntime()
  {
    return $this->dockerRuntime;
  }
  
  public function setDockerSiblingContainers(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicyFeature $dockerSiblingContainers)
  {
    $this->dockerSiblingContainers = $dockerSiblingContainers;
  }
  
  public function getDockerSiblingContainers()
  {
    return $this->dockerSiblingContainers;
  }
  public function setLinuxIsolation($linuxIsolation)
  {
    $this->linuxIsolation = $linuxIsolation;
  }
  public function getLinuxIsolation()
  {
    return $this->linuxIsolation;
  }
}


class_alias(GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicy::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemotebuildexecutionAdminV1alphaFeaturePolicy');

<?php


namespace Google\Service\CloudBuild;

class GitLabEnterpriseConfig extends \Google\Model
{
  
  public $hostUri;
  protected $serviceDirectoryConfigType = ServiceDirectoryConfig::class;
  protected $serviceDirectoryConfigDataType = '';
  
  public $sslCa;

  
  public function setHostUri($hostUri)
  {
    $this->hostUri = $hostUri;
  }
  
  public function getHostUri()
  {
    return $this->hostUri;
  }
  
  public function setServiceDirectoryConfig(ServiceDirectoryConfig $serviceDirectoryConfig)
  {
    $this->serviceDirectoryConfig = $serviceDirectoryConfig;
  }
  
  public function getServiceDirectoryConfig()
  {
    return $this->serviceDirectoryConfig;
  }
  
  public function setSslCa($sslCa)
  {
    $this->sslCa = $sslCa;
  }
  
  public function getSslCa()
  {
    return $this->sslCa;
  }
}


class_alias(GitLabEnterpriseConfig::class, 'Google_Service_CloudBuild_GitLabEnterpriseConfig');

<?php


namespace Google\Service\CloudBuild;

class ListGithubEnterpriseConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'configs';
  protected $configsType = GitHubEnterpriseConfig::class;
  protected $configsDataType = 'array';

  
  public function setConfigs($configs)
  {
    $this->configs = $configs;
  }
  
  public function getConfigs()
  {
    return $this->configs;
  }
}


class_alias(ListGithubEnterpriseConfigsResponse::class, 'Google_Service_CloudBuild_ListGithubEnterpriseConfigsResponse');

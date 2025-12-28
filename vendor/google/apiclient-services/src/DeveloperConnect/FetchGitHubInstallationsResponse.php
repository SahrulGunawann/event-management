<?php


namespace Google\Service\DeveloperConnect;

class FetchGitHubInstallationsResponse extends \Google\Collection
{
  protected $collection_key = 'installations';
  protected $installationsType = Installation::class;
  protected $installationsDataType = 'array';

  
  public function setInstallations($installations)
  {
    $this->installations = $installations;
  }
  
  public function getInstallations()
  {
    return $this->installations;
  }
}


class_alias(FetchGitHubInstallationsResponse::class, 'Google_Service_DeveloperConnect_FetchGitHubInstallationsResponse');

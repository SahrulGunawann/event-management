<?php


namespace Google\Service\DeveloperConnect;

class RuntimeConfig extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_LINKED = 'LINKED';
  
  public const STATE_UNLINKED = 'UNLINKED';
  protected $appHubServiceType = AppHubService::class;
  protected $appHubServiceDataType = '';
  protected $appHubWorkloadType = AppHubWorkload::class;
  protected $appHubWorkloadDataType = '';
  protected $gkeWorkloadType = GKEWorkload::class;
  protected $gkeWorkloadDataType = '';
  protected $googleCloudRunType = GoogleCloudRun::class;
  protected $googleCloudRunDataType = '';
  
  public $state;
  
  public $uri;

  
  public function setAppHubService(AppHubService $appHubService)
  {
    $this->appHubService = $appHubService;
  }
  
  public function getAppHubService()
  {
    return $this->appHubService;
  }
  
  public function setAppHubWorkload(AppHubWorkload $appHubWorkload)
  {
    $this->appHubWorkload = $appHubWorkload;
  }
  
  public function getAppHubWorkload()
  {
    return $this->appHubWorkload;
  }
  
  public function setGkeWorkload(GKEWorkload $gkeWorkload)
  {
    $this->gkeWorkload = $gkeWorkload;
  }
  
  public function getGkeWorkload()
  {
    return $this->gkeWorkload;
  }
  
  public function setGoogleCloudRun(GoogleCloudRun $googleCloudRun)
  {
    $this->googleCloudRun = $googleCloudRun;
  }
  
  public function getGoogleCloudRun()
  {
    return $this->googleCloudRun;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RuntimeConfig::class, 'Google_Service_DeveloperConnect_RuntimeConfig');

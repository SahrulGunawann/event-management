<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1JiraSourceJiraQueries extends \Google\Collection
{
  protected $collection_key = 'projects';
  protected $apiKeyConfigType = GoogleCloudAiplatformV1ApiAuthApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';
  
  public $customQueries;
  
  public $email;
  
  public $projects;
  
  public $serverUri;

  
  public function setApiKeyConfig(GoogleCloudAiplatformV1ApiAuthApiKeyConfig $apiKeyConfig)
  {
    $this->apiKeyConfig = $apiKeyConfig;
  }
  
  public function getApiKeyConfig()
  {
    return $this->apiKeyConfig;
  }
  
  public function setCustomQueries($customQueries)
  {
    $this->customQueries = $customQueries;
  }
  
  public function getCustomQueries()
  {
    return $this->customQueries;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setProjects($projects)
  {
    $this->projects = $projects;
  }
  
  public function getProjects()
  {
    return $this->projects;
  }
  
  public function setServerUri($serverUri)
  {
    $this->serverUri = $serverUri;
  }
  
  public function getServerUri()
  {
    return $this->serverUri;
  }
}


class_alias(GoogleCloudAiplatformV1JiraSourceJiraQueries::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1JiraSourceJiraQueries');

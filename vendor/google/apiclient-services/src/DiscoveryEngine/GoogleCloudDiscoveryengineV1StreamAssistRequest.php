<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1StreamAssistRequest extends \Google\Model
{
  protected $generationSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestGenerationSpec::class;
  protected $generationSpecDataType = '';
  protected $queryType = GoogleCloudDiscoveryengineV1Query::class;
  protected $queryDataType = '';
  
  public $session;
  protected $toolsSpecType = GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpec::class;
  protected $toolsSpecDataType = '';
  protected $userMetadataType = GoogleCloudDiscoveryengineV1AssistUserMetadata::class;
  protected $userMetadataDataType = '';

  
  public function setGenerationSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestGenerationSpec $generationSpec)
  {
    $this->generationSpec = $generationSpec;
  }
  
  public function getGenerationSpec()
  {
    return $this->generationSpec;
  }
  
  public function setQuery(GoogleCloudDiscoveryengineV1Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setSession($session)
  {
    $this->session = $session;
  }
  
  public function getSession()
  {
    return $this->session;
  }
  
  public function setToolsSpec(GoogleCloudDiscoveryengineV1StreamAssistRequestToolsSpec $toolsSpec)
  {
    $this->toolsSpec = $toolsSpec;
  }
  
  public function getToolsSpec()
  {
    return $this->toolsSpec;
  }
  
  public function setUserMetadata(GoogleCloudDiscoveryengineV1AssistUserMetadata $userMetadata)
  {
    $this->userMetadata = $userMetadata;
  }
  
  public function getUserMetadata()
  {
    return $this->userMetadata;
  }
}


class_alias(GoogleCloudDiscoveryengineV1StreamAssistRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1StreamAssistRequest');

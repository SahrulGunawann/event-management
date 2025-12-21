<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1EventingConfig extends \Google\Collection
{
  protected $collection_key = 'privateConnectivityAllowlistedProjects';
  protected $additionalVariablesType = GoogleCloudConnectorsV1ConfigVariable::class;
  protected $additionalVariablesDataType = 'array';
  protected $authConfigType = GoogleCloudConnectorsV1AuthConfig::class;
  protected $authConfigDataType = '';
  protected $deadLetterConfigType = GoogleCloudConnectorsV1EventingConfigDeadLetterConfig::class;
  protected $deadLetterConfigDataType = '';
  protected $enrichmentConfigType = GoogleCloudConnectorsV1EnrichmentConfig::class;
  protected $enrichmentConfigDataType = '';
  
  public $enrichmentEnabled;
  
  public $eventsListenerIngressEndpoint;
  protected $listenerAuthConfigType = GoogleCloudConnectorsV1AuthConfig::class;
  protected $listenerAuthConfigDataType = '';
  
  public $privateConnectivityAllowlistedProjects;
  
  public $privateConnectivityEnabled;
  protected $proxyDestinationConfigType = GoogleCloudConnectorsV1DestinationConfig::class;
  protected $proxyDestinationConfigDataType = '';
  protected $registrationDestinationConfigType = GoogleCloudConnectorsV1DestinationConfig::class;
  protected $registrationDestinationConfigDataType = '';
  protected $sslConfigType = GoogleCloudConnectorsV1SslConfig::class;
  protected $sslConfigDataType = '';

  
  public function setAdditionalVariables($additionalVariables)
  {
    $this->additionalVariables = $additionalVariables;
  }
  
  public function getAdditionalVariables()
  {
    return $this->additionalVariables;
  }
  
  public function setAuthConfig(GoogleCloudConnectorsV1AuthConfig $authConfig)
  {
    $this->authConfig = $authConfig;
  }
  
  public function getAuthConfig()
  {
    return $this->authConfig;
  }
  
  public function setDeadLetterConfig(GoogleCloudConnectorsV1EventingConfigDeadLetterConfig $deadLetterConfig)
  {
    $this->deadLetterConfig = $deadLetterConfig;
  }
  
  public function getDeadLetterConfig()
  {
    return $this->deadLetterConfig;
  }
  
  public function setEnrichmentConfig(GoogleCloudConnectorsV1EnrichmentConfig $enrichmentConfig)
  {
    $this->enrichmentConfig = $enrichmentConfig;
  }
  
  public function getEnrichmentConfig()
  {
    return $this->enrichmentConfig;
  }
  
  public function setEnrichmentEnabled($enrichmentEnabled)
  {
    $this->enrichmentEnabled = $enrichmentEnabled;
  }
  
  public function getEnrichmentEnabled()
  {
    return $this->enrichmentEnabled;
  }
  
  public function setEventsListenerIngressEndpoint($eventsListenerIngressEndpoint)
  {
    $this->eventsListenerIngressEndpoint = $eventsListenerIngressEndpoint;
  }
  
  public function getEventsListenerIngressEndpoint()
  {
    return $this->eventsListenerIngressEndpoint;
  }
  
  public function setListenerAuthConfig(GoogleCloudConnectorsV1AuthConfig $listenerAuthConfig)
  {
    $this->listenerAuthConfig = $listenerAuthConfig;
  }
  
  public function getListenerAuthConfig()
  {
    return $this->listenerAuthConfig;
  }
  
  public function setPrivateConnectivityAllowlistedProjects($privateConnectivityAllowlistedProjects)
  {
    $this->privateConnectivityAllowlistedProjects = $privateConnectivityAllowlistedProjects;
  }
  
  public function getPrivateConnectivityAllowlistedProjects()
  {
    return $this->privateConnectivityAllowlistedProjects;
  }
  
  public function setPrivateConnectivityEnabled($privateConnectivityEnabled)
  {
    $this->privateConnectivityEnabled = $privateConnectivityEnabled;
  }
  
  public function getPrivateConnectivityEnabled()
  {
    return $this->privateConnectivityEnabled;
  }
  
  public function setProxyDestinationConfig(GoogleCloudConnectorsV1DestinationConfig $proxyDestinationConfig)
  {
    $this->proxyDestinationConfig = $proxyDestinationConfig;
  }
  
  public function getProxyDestinationConfig()
  {
    return $this->proxyDestinationConfig;
  }
  
  public function setRegistrationDestinationConfig(GoogleCloudConnectorsV1DestinationConfig $registrationDestinationConfig)
  {
    $this->registrationDestinationConfig = $registrationDestinationConfig;
  }
  
  public function getRegistrationDestinationConfig()
  {
    return $this->registrationDestinationConfig;
  }
  
  public function setSslConfig(GoogleCloudConnectorsV1SslConfig $sslConfig)
  {
    $this->sslConfig = $sslConfig;
  }
  
  public function getSslConfig()
  {
    return $this->sslConfig;
  }
}


class_alias(GoogleCloudConnectorsV1EventingConfig::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1EventingConfig');

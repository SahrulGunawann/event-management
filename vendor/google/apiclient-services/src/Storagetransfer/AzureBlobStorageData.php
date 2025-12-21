<?php


namespace Google\Service\Storagetransfer;

class AzureBlobStorageData extends \Google\Model
{
  protected $azureCredentialsType = AzureCredentials::class;
  protected $azureCredentialsDataType = '';
  
  public $container;
  
  public $credentialsSecret;
  protected $federatedIdentityConfigType = FederatedIdentityConfig::class;
  protected $federatedIdentityConfigDataType = '';
  
  public $path;
  
  public $privateNetworkService;
  
  public $storageAccount;

  
  public function setAzureCredentials(AzureCredentials $azureCredentials)
  {
    $this->azureCredentials = $azureCredentials;
  }
  
  public function getAzureCredentials()
  {
    return $this->azureCredentials;
  }
  
  public function setContainer($container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setCredentialsSecret($credentialsSecret)
  {
    $this->credentialsSecret = $credentialsSecret;
  }
  
  public function getCredentialsSecret()
  {
    return $this->credentialsSecret;
  }
  
  public function setFederatedIdentityConfig(FederatedIdentityConfig $federatedIdentityConfig)
  {
    $this->federatedIdentityConfig = $federatedIdentityConfig;
  }
  
  public function getFederatedIdentityConfig()
  {
    return $this->federatedIdentityConfig;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setPrivateNetworkService($privateNetworkService)
  {
    $this->privateNetworkService = $privateNetworkService;
  }
  
  public function getPrivateNetworkService()
  {
    return $this->privateNetworkService;
  }
  
  public function setStorageAccount($storageAccount)
  {
    $this->storageAccount = $storageAccount;
  }
  
  public function getStorageAccount()
  {
    return $this->storageAccount;
  }
}


class_alias(AzureBlobStorageData::class, 'Google_Service_Storagetransfer_AzureBlobStorageData');

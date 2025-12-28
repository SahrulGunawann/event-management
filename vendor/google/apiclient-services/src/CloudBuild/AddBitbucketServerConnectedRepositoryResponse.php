<?php


namespace Google\Service\CloudBuild;

class AddBitbucketServerConnectedRepositoryResponse extends \Google\Model
{
  
  public $config;
  protected $connectedRepositoryType = BitbucketServerRepositoryId::class;
  protected $connectedRepositoryDataType = '';

  
  public function setConfig($config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setConnectedRepository(BitbucketServerRepositoryId $connectedRepository)
  {
    $this->connectedRepository = $connectedRepository;
  }
  
  public function getConnectedRepository()
  {
    return $this->connectedRepository;
  }
}


class_alias(AddBitbucketServerConnectedRepositoryResponse::class, 'Google_Service_CloudBuild_AddBitbucketServerConnectedRepositoryResponse');

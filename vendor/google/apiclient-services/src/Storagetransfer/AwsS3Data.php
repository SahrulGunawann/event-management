<?php


namespace Google\Service\Storagetransfer;

class AwsS3Data extends \Google\Model
{
  protected $awsAccessKeyType = AwsAccessKey::class;
  protected $awsAccessKeyDataType = '';
  
  public $bucketName;
  
  public $cloudfrontDomain;
  
  public $credentialsSecret;
  
  public $managedPrivateNetwork;
  
  public $path;
  
  public $privateNetworkService;
  
  public $roleArn;

  
  public function setAwsAccessKey(AwsAccessKey $awsAccessKey)
  {
    $this->awsAccessKey = $awsAccessKey;
  }
  
  public function getAwsAccessKey()
  {
    return $this->awsAccessKey;
  }
  
  public function setBucketName($bucketName)
  {
    $this->bucketName = $bucketName;
  }
  
  public function getBucketName()
  {
    return $this->bucketName;
  }
  
  public function setCloudfrontDomain($cloudfrontDomain)
  {
    $this->cloudfrontDomain = $cloudfrontDomain;
  }
  
  public function getCloudfrontDomain()
  {
    return $this->cloudfrontDomain;
  }
  
  public function setCredentialsSecret($credentialsSecret)
  {
    $this->credentialsSecret = $credentialsSecret;
  }
  
  public function getCredentialsSecret()
  {
    return $this->credentialsSecret;
  }
  
  public function setManagedPrivateNetwork($managedPrivateNetwork)
  {
    $this->managedPrivateNetwork = $managedPrivateNetwork;
  }
  
  public function getManagedPrivateNetwork()
  {
    return $this->managedPrivateNetwork;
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
  
  public function setRoleArn($roleArn)
  {
    $this->roleArn = $roleArn;
  }
  
  public function getRoleArn()
  {
    return $this->roleArn;
  }
}


class_alias(AwsS3Data::class, 'Google_Service_Storagetransfer_AwsS3Data');

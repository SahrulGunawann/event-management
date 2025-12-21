<?php


namespace Google\Service\CloudBuild;

class BatchCreateBitbucketServerConnectedRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'bitbucketServerConnectedRepositories';
  protected $bitbucketServerConnectedRepositoriesType = BitbucketServerConnectedRepository::class;
  protected $bitbucketServerConnectedRepositoriesDataType = 'array';

  
  public function setBitbucketServerConnectedRepositories($bitbucketServerConnectedRepositories)
  {
    $this->bitbucketServerConnectedRepositories = $bitbucketServerConnectedRepositories;
  }
  
  public function getBitbucketServerConnectedRepositories()
  {
    return $this->bitbucketServerConnectedRepositories;
  }
}


class_alias(BatchCreateBitbucketServerConnectedRepositoriesResponse::class, 'Google_Service_CloudBuild_BatchCreateBitbucketServerConnectedRepositoriesResponse');

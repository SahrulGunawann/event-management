<?php


namespace Google\Service\CloudBuild;

class ListBitbucketServerRepositoriesResponse extends \Google\Collection
{
  protected $collection_key = 'bitbucketServerRepositories';
  protected $bitbucketServerRepositoriesType = BitbucketServerRepository::class;
  protected $bitbucketServerRepositoriesDataType = 'array';
  
  public $nextPageToken;

  
  public function setBitbucketServerRepositories($bitbucketServerRepositories)
  {
    $this->bitbucketServerRepositories = $bitbucketServerRepositories;
  }
  
  public function getBitbucketServerRepositories()
  {
    return $this->bitbucketServerRepositories;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListBitbucketServerRepositoriesResponse::class, 'Google_Service_CloudBuild_ListBitbucketServerRepositoriesResponse');

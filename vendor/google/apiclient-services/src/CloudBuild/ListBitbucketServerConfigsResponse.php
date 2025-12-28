<?php


namespace Google\Service\CloudBuild;

class ListBitbucketServerConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'bitbucketServerConfigs';
  protected $bitbucketServerConfigsType = BitbucketServerConfig::class;
  protected $bitbucketServerConfigsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBitbucketServerConfigs($bitbucketServerConfigs)
  {
    $this->bitbucketServerConfigs = $bitbucketServerConfigs;
  }
  
  public function getBitbucketServerConfigs()
  {
    return $this->bitbucketServerConfigs;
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


class_alias(ListBitbucketServerConfigsResponse::class, 'Google_Service_CloudBuild_ListBitbucketServerConfigsResponse');

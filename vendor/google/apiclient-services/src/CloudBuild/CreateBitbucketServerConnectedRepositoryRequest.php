<?php


namespace Google\Service\CloudBuild;

class CreateBitbucketServerConnectedRepositoryRequest extends \Google\Model
{
  protected $bitbucketServerConnectedRepositoryType = BitbucketServerConnectedRepository::class;
  protected $bitbucketServerConnectedRepositoryDataType = '';
  
  public $parent;

  
  public function setBitbucketServerConnectedRepository(BitbucketServerConnectedRepository $bitbucketServerConnectedRepository)
  {
    $this->bitbucketServerConnectedRepository = $bitbucketServerConnectedRepository;
  }
  
  public function getBitbucketServerConnectedRepository()
  {
    return $this->bitbucketServerConnectedRepository;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateBitbucketServerConnectedRepositoryRequest::class, 'Google_Service_CloudBuild_CreateBitbucketServerConnectedRepositoryRequest');

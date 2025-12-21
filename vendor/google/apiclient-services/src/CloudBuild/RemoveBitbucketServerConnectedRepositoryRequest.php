<?php


namespace Google\Service\CloudBuild;

class RemoveBitbucketServerConnectedRepositoryRequest extends \Google\Model
{
  protected $connectedRepositoryType = BitbucketServerRepositoryId::class;
  protected $connectedRepositoryDataType = '';

  
  public function setConnectedRepository(BitbucketServerRepositoryId $connectedRepository)
  {
    $this->connectedRepository = $connectedRepository;
  }
  
  public function getConnectedRepository()
  {
    return $this->connectedRepository;
  }
}


class_alias(RemoveBitbucketServerConnectedRepositoryRequest::class, 'Google_Service_CloudBuild_RemoveBitbucketServerConnectedRepositoryRequest');

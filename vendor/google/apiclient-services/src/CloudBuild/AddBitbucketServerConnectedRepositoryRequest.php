<?php


namespace Google\Service\CloudBuild;

class AddBitbucketServerConnectedRepositoryRequest extends \Google\Model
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


class_alias(AddBitbucketServerConnectedRepositoryRequest::class, 'Google_Service_CloudBuild_AddBitbucketServerConnectedRepositoryRequest');

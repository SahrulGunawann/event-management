<?php


namespace Google\Service\CloudBuild;

class BitbucketServerRepository extends \Google\Model
{
  
  public $browseUri;
  
  public $description;
  
  public $displayName;
  
  public $name;
  protected $repoIdType = BitbucketServerRepositoryId::class;
  protected $repoIdDataType = '';

  
  public function setBrowseUri($browseUri)
  {
    $this->browseUri = $browseUri;
  }
  
  public function getBrowseUri()
  {
    return $this->browseUri;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRepoId(BitbucketServerRepositoryId $repoId)
  {
    $this->repoId = $repoId;
  }
  
  public function getRepoId()
  {
    return $this->repoId;
  }
}


class_alias(BitbucketServerRepository::class, 'Google_Service_CloudBuild_BitbucketServerRepository');

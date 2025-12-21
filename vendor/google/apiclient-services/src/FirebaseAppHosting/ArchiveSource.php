<?php


namespace Google\Service\FirebaseAppHosting;

class ArchiveSource extends \Google\Model
{
  protected $authorType = SourceUserMetadata::class;
  protected $authorDataType = '';
  
  public $description;
  
  public $externalSignedUri;
  
  public $rootDirectory;
  
  public $userStorageUri;

  
  public function setAuthor(SourceUserMetadata $author)
  {
    $this->author = $author;
  }
  
  public function getAuthor()
  {
    return $this->author;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExternalSignedUri($externalSignedUri)
  {
    $this->externalSignedUri = $externalSignedUri;
  }
  
  public function getExternalSignedUri()
  {
    return $this->externalSignedUri;
  }
  
  public function setRootDirectory($rootDirectory)
  {
    $this->rootDirectory = $rootDirectory;
  }
  
  public function getRootDirectory()
  {
    return $this->rootDirectory;
  }
  
  public function setUserStorageUri($userStorageUri)
  {
    $this->userStorageUri = $userStorageUri;
  }
  
  public function getUserStorageUri()
  {
    return $this->userStorageUri;
  }
}


class_alias(ArchiveSource::class, 'Google_Service_FirebaseAppHosting_ArchiveSource');

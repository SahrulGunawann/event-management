<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataBlobstore2Info extends \Google\Model
{
  
  public $blobGeneration;
  
  public $blobId;
  
  public $downloadExternalReadToken;
  
  public $downloadReadHandle;
  
  public $readToken;
  
  public $uploadMetadataContainer;

  
  public function setBlobGeneration($blobGeneration)
  {
    $this->blobGeneration = $blobGeneration;
  }
  
  public function getBlobGeneration()
  {
    return $this->blobGeneration;
  }
  
  public function setBlobId($blobId)
  {
    $this->blobId = $blobId;
  }
  
  public function getBlobId()
  {
    return $this->blobId;
  }
  
  public function setDownloadExternalReadToken($downloadExternalReadToken)
  {
    $this->downloadExternalReadToken = $downloadExternalReadToken;
  }
  
  public function getDownloadExternalReadToken()
  {
    return $this->downloadExternalReadToken;
  }
  
  public function setDownloadReadHandle($downloadReadHandle)
  {
    $this->downloadReadHandle = $downloadReadHandle;
  }
  
  public function getDownloadReadHandle()
  {
    return $this->downloadReadHandle;
  }
  
  public function setReadToken($readToken)
  {
    $this->readToken = $readToken;
  }
  
  public function getReadToken()
  {
    return $this->readToken;
  }
  
  public function setUploadMetadataContainer($uploadMetadataContainer)
  {
    $this->uploadMetadataContainer = $uploadMetadataContainer;
  }
  
  public function getUploadMetadataContainer()
  {
    return $this->uploadMetadataContainer;
  }
}


class_alias(GdataBlobstore2Info::class, 'Google_Service_FirebaseAppDistribution_GdataBlobstore2Info');

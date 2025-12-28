<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCustomEmoji extends \Google\Model
{
  
  public $blobId;
  
  public $contentType;
  
  public $createTimeMicros;
  protected $creatorUserIdType = UserId::class;
  protected $creatorUserIdDataType = '';
  
  public $deleteTimeMicros;
  
  public $ephemeralUrl;
  protected $ownerCustomerIdType = CustomerId::class;
  protected $ownerCustomerIdDataType = '';
  
  public $readToken;
  
  public $shortcode;
  
  public $state;
  
  public $updateTimeMicros;
  
  public $uuid;

  
  public function setBlobId($blobId)
  {
    $this->blobId = $blobId;
  }
  
  public function getBlobId()
  {
    return $this->blobId;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setCreateTimeMicros($createTimeMicros)
  {
    $this->createTimeMicros = $createTimeMicros;
  }
  
  public function getCreateTimeMicros()
  {
    return $this->createTimeMicros;
  }
  
  public function setCreatorUserId(UserId $creatorUserId)
  {
    $this->creatorUserId = $creatorUserId;
  }
  
  public function getCreatorUserId()
  {
    return $this->creatorUserId;
  }
  
  public function setDeleteTimeMicros($deleteTimeMicros)
  {
    $this->deleteTimeMicros = $deleteTimeMicros;
  }
  
  public function getDeleteTimeMicros()
  {
    return $this->deleteTimeMicros;
  }
  
  public function setEphemeralUrl($ephemeralUrl)
  {
    $this->ephemeralUrl = $ephemeralUrl;
  }
  
  public function getEphemeralUrl()
  {
    return $this->ephemeralUrl;
  }
  
  public function setOwnerCustomerId(CustomerId $ownerCustomerId)
  {
    $this->ownerCustomerId = $ownerCustomerId;
  }
  
  public function getOwnerCustomerId()
  {
    return $this->ownerCustomerId;
  }
  
  public function setReadToken($readToken)
  {
    $this->readToken = $readToken;
  }
  
  public function getReadToken()
  {
    return $this->readToken;
  }
  
  public function setShortcode($shortcode)
  {
    $this->shortcode = $shortcode;
  }
  
  public function getShortcode()
  {
    return $this->shortcode;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTimeMicros($updateTimeMicros)
  {
    $this->updateTimeMicros = $updateTimeMicros;
  }
  
  public function getUpdateTimeMicros()
  {
    return $this->updateTimeMicros;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(AppsDynamiteSharedCustomEmoji::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCustomEmoji');

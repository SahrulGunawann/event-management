<?php


namespace Google\Service\Storage;

class StorageObject extends \Google\Collection
{
  protected $collection_key = 'acl';
  protected $aclType = ObjectAccessControl::class;
  protected $aclDataType = 'array';
  
  public $bucket;
  
  public $cacheControl;
  
  public $componentCount;
  
  public $contentDisposition;
  
  public $contentEncoding;
  
  public $contentLanguage;
  
  public $contentType;
  protected $contextsType = StorageObjectContexts::class;
  protected $contextsDataType = '';
  
  public $crc32c;
  
  public $customTime;
  protected $customerEncryptionType = StorageObjectCustomerEncryption::class;
  protected $customerEncryptionDataType = '';
  
  public $etag;
  
  public $eventBasedHold;
  
  public $generation;
  
  public $hardDeleteTime;
  
  public $id;
  
  public $kind;
  
  public $kmsKeyName;
  
  public $md5Hash;
  
  public $mediaLink;
  
  public $metadata;
  
  public $metageneration;
  
  public $name;
  protected $ownerType = StorageObjectOwner::class;
  protected $ownerDataType = '';
  
  public $restoreToken;
  protected $retentionType = StorageObjectRetention::class;
  protected $retentionDataType = '';
  
  public $retentionExpirationTime;
  
  public $selfLink;
  
  public $size;
  
  public $softDeleteTime;
  
  public $storageClass;
  
  public $temporaryHold;
  
  public $timeCreated;
  
  public $timeDeleted;
  
  public $timeFinalized;
  
  public $timeStorageClassUpdated;
  
  public $updated;

  
  public function setAcl($acl)
  {
    $this->acl = $acl;
  }
  
  public function getAcl()
  {
    return $this->acl;
  }
  
  public function setBucket($bucket)
  {
    $this->bucket = $bucket;
  }
  
  public function getBucket()
  {
    return $this->bucket;
  }
  
  public function setCacheControl($cacheControl)
  {
    $this->cacheControl = $cacheControl;
  }
  
  public function getCacheControl()
  {
    return $this->cacheControl;
  }
  
  public function setComponentCount($componentCount)
  {
    $this->componentCount = $componentCount;
  }
  
  public function getComponentCount()
  {
    return $this->componentCount;
  }
  
  public function setContentDisposition($contentDisposition)
  {
    $this->contentDisposition = $contentDisposition;
  }
  
  public function getContentDisposition()
  {
    return $this->contentDisposition;
  }
  
  public function setContentEncoding($contentEncoding)
  {
    $this->contentEncoding = $contentEncoding;
  }
  
  public function getContentEncoding()
  {
    return $this->contentEncoding;
  }
  
  public function setContentLanguage($contentLanguage)
  {
    $this->contentLanguage = $contentLanguage;
  }
  
  public function getContentLanguage()
  {
    return $this->contentLanguage;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setContexts(StorageObjectContexts $contexts)
  {
    $this->contexts = $contexts;
  }
  
  public function getContexts()
  {
    return $this->contexts;
  }
  
  public function setCrc32c($crc32c)
  {
    $this->crc32c = $crc32c;
  }
  
  public function getCrc32c()
  {
    return $this->crc32c;
  }
  
  public function setCustomTime($customTime)
  {
    $this->customTime = $customTime;
  }
  
  public function getCustomTime()
  {
    return $this->customTime;
  }
  
  public function setCustomerEncryption(StorageObjectCustomerEncryption $customerEncryption)
  {
    $this->customerEncryption = $customerEncryption;
  }
  
  public function getCustomerEncryption()
  {
    return $this->customerEncryption;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setEventBasedHold($eventBasedHold)
  {
    $this->eventBasedHold = $eventBasedHold;
  }
  
  public function getEventBasedHold()
  {
    return $this->eventBasedHold;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setHardDeleteTime($hardDeleteTime)
  {
    $this->hardDeleteTime = $hardDeleteTime;
  }
  
  public function getHardDeleteTime()
  {
    return $this->hardDeleteTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setMd5Hash($md5Hash)
  {
    $this->md5Hash = $md5Hash;
  }
  
  public function getMd5Hash()
  {
    return $this->md5Hash;
  }
  
  public function setMediaLink($mediaLink)
  {
    $this->mediaLink = $mediaLink;
  }
  
  public function getMediaLink()
  {
    return $this->mediaLink;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMetageneration($metageneration)
  {
    $this->metageneration = $metageneration;
  }
  
  public function getMetageneration()
  {
    return $this->metageneration;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOwner(StorageObjectOwner $owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setRestoreToken($restoreToken)
  {
    $this->restoreToken = $restoreToken;
  }
  
  public function getRestoreToken()
  {
    return $this->restoreToken;
  }
  
  public function setRetention(StorageObjectRetention $retention)
  {
    $this->retention = $retention;
  }
  
  public function getRetention()
  {
    return $this->retention;
  }
  
  public function setRetentionExpirationTime($retentionExpirationTime)
  {
    $this->retentionExpirationTime = $retentionExpirationTime;
  }
  
  public function getRetentionExpirationTime()
  {
    return $this->retentionExpirationTime;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSoftDeleteTime($softDeleteTime)
  {
    $this->softDeleteTime = $softDeleteTime;
  }
  
  public function getSoftDeleteTime()
  {
    return $this->softDeleteTime;
  }
  
  public function setStorageClass($storageClass)
  {
    $this->storageClass = $storageClass;
  }
  
  public function getStorageClass()
  {
    return $this->storageClass;
  }
  
  public function setTemporaryHold($temporaryHold)
  {
    $this->temporaryHold = $temporaryHold;
  }
  
  public function getTemporaryHold()
  {
    return $this->temporaryHold;
  }
  
  public function setTimeCreated($timeCreated)
  {
    $this->timeCreated = $timeCreated;
  }
  
  public function getTimeCreated()
  {
    return $this->timeCreated;
  }
  
  public function setTimeDeleted($timeDeleted)
  {
    $this->timeDeleted = $timeDeleted;
  }
  
  public function getTimeDeleted()
  {
    return $this->timeDeleted;
  }
  
  public function setTimeFinalized($timeFinalized)
  {
    $this->timeFinalized = $timeFinalized;
  }
  
  public function getTimeFinalized()
  {
    return $this->timeFinalized;
  }
  
  public function setTimeStorageClassUpdated($timeStorageClassUpdated)
  {
    $this->timeStorageClassUpdated = $timeStorageClassUpdated;
  }
  
  public function getTimeStorageClassUpdated()
  {
    return $this->timeStorageClassUpdated;
  }
  
  public function setUpdated($updated)
  {
    $this->updated = $updated;
  }
  
  public function getUpdated()
  {
    return $this->updated;
  }
}


class_alias(StorageObject::class, 'Google_Service_Storage_StorageObject');

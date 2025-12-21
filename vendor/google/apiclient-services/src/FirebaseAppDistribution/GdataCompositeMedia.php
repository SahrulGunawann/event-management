<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataCompositeMedia extends \Google\Model
{
  
  public const REFERENCE_TYPE_PATH = 'PATH';
  
  public const REFERENCE_TYPE_BLOB_REF = 'BLOB_REF';
  
  public const REFERENCE_TYPE_INLINE = 'INLINE';
  
  public const REFERENCE_TYPE_BIGSTORE_REF = 'BIGSTORE_REF';
  
  public const REFERENCE_TYPE_COSMO_BINARY_REFERENCE = 'COSMO_BINARY_REFERENCE';
  
  public $blobRef;
  protected $blobstore2InfoType = GdataBlobstore2Info::class;
  protected $blobstore2InfoDataType = '';
  
  public $cosmoBinaryReference;
  
  public $crc32cHash;
  
  public $inline;
  
  public $length;
  
  public $md5Hash;
  protected $objectIdType = GdataObjectId::class;
  protected $objectIdDataType = '';
  
  public $path;
  
  public $referenceType;
  
  public $sha1Hash;

  
  public function setBlobRef($blobRef)
  {
    $this->blobRef = $blobRef;
  }
  
  public function getBlobRef()
  {
    return $this->blobRef;
  }
  
  public function setBlobstore2Info(GdataBlobstore2Info $blobstore2Info)
  {
    $this->blobstore2Info = $blobstore2Info;
  }
  
  public function getBlobstore2Info()
  {
    return $this->blobstore2Info;
  }
  
  public function setCosmoBinaryReference($cosmoBinaryReference)
  {
    $this->cosmoBinaryReference = $cosmoBinaryReference;
  }
  
  public function getCosmoBinaryReference()
  {
    return $this->cosmoBinaryReference;
  }
  
  public function setCrc32cHash($crc32cHash)
  {
    $this->crc32cHash = $crc32cHash;
  }
  
  public function getCrc32cHash()
  {
    return $this->crc32cHash;
  }
  
  public function setInline($inline)
  {
    $this->inline = $inline;
  }
  
  public function getInline()
  {
    return $this->inline;
  }
  
  public function setLength($length)
  {
    $this->length = $length;
  }
  
  public function getLength()
  {
    return $this->length;
  }
  
  public function setMd5Hash($md5Hash)
  {
    $this->md5Hash = $md5Hash;
  }
  
  public function getMd5Hash()
  {
    return $this->md5Hash;
  }
  
  public function setObjectId(GdataObjectId $objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setReferenceType($referenceType)
  {
    $this->referenceType = $referenceType;
  }
  
  public function getReferenceType()
  {
    return $this->referenceType;
  }
  
  public function setSha1Hash($sha1Hash)
  {
    $this->sha1Hash = $sha1Hash;
  }
  
  public function getSha1Hash()
  {
    return $this->sha1Hash;
  }
}


class_alias(GdataCompositeMedia::class, 'Google_Service_FirebaseAppDistribution_GdataCompositeMedia');

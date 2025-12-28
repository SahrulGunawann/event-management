<?php


namespace Google\Service\FirebaseAppDistribution;

class GdataMedia extends \Google\Collection
{
  
  public const REFERENCE_TYPE_PATH = 'PATH';
  
  public const REFERENCE_TYPE_BLOB_REF = 'BLOB_REF';
  
  public const REFERENCE_TYPE_INLINE = 'INLINE';
  
  public const REFERENCE_TYPE_GET_MEDIA = 'GET_MEDIA';
  
  public const REFERENCE_TYPE_COMPOSITE_MEDIA = 'COMPOSITE_MEDIA';
  
  public const REFERENCE_TYPE_BIGSTORE_REF = 'BIGSTORE_REF';
  
  public const REFERENCE_TYPE_DIFF_VERSION_RESPONSE = 'DIFF_VERSION_RESPONSE';
  
  public const REFERENCE_TYPE_DIFF_CHECKSUMS_RESPONSE = 'DIFF_CHECKSUMS_RESPONSE';
  
  public const REFERENCE_TYPE_DIFF_DOWNLOAD_RESPONSE = 'DIFF_DOWNLOAD_RESPONSE';
  
  public const REFERENCE_TYPE_DIFF_UPLOAD_REQUEST = 'DIFF_UPLOAD_REQUEST';
  
  public const REFERENCE_TYPE_DIFF_UPLOAD_RESPONSE = 'DIFF_UPLOAD_RESPONSE';
  
  public const REFERENCE_TYPE_COSMO_BINARY_REFERENCE = 'COSMO_BINARY_REFERENCE';
  
  public const REFERENCE_TYPE_ARBITRARY_BYTES = 'ARBITRARY_BYTES';
  protected $collection_key = 'compositeMedia';
  
  public $algorithm;
  
  public $bigstoreObjectRef;
  
  public $blobRef;
  protected $blobstore2InfoType = GdataBlobstore2Info::class;
  protected $blobstore2InfoDataType = '';
  protected $compositeMediaType = GdataCompositeMedia::class;
  protected $compositeMediaDataType = 'array';
  
  public $contentType;
  protected $contentTypeInfoType = GdataContentTypeInfo::class;
  protected $contentTypeInfoDataType = '';
  
  public $cosmoBinaryReference;
  
  public $crc32cHash;
  protected $diffChecksumsResponseType = GdataDiffChecksumsResponse::class;
  protected $diffChecksumsResponseDataType = '';
  protected $diffDownloadResponseType = GdataDiffDownloadResponse::class;
  protected $diffDownloadResponseDataType = '';
  protected $diffUploadRequestType = GdataDiffUploadRequest::class;
  protected $diffUploadRequestDataType = '';
  protected $diffUploadResponseType = GdataDiffUploadResponse::class;
  protected $diffUploadResponseDataType = '';
  protected $diffVersionResponseType = GdataDiffVersionResponse::class;
  protected $diffVersionResponseDataType = '';
  protected $downloadParametersType = GdataDownloadParameters::class;
  protected $downloadParametersDataType = '';
  
  public $filename;
  
  public $hash;
  
  public $hashVerified;
  
  public $inline;
  
  public $isPotentialRetry;
  
  public $length;
  
  public $md5Hash;
  
  public $mediaId;
  protected $objectIdType = GdataObjectId::class;
  protected $objectIdDataType = '';
  
  public $path;
  
  public $referenceType;
  
  public $sha1Hash;
  
  public $sha256Hash;
  
  public $timestamp;
  
  public $token;

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setBigstoreObjectRef($bigstoreObjectRef)
  {
    $this->bigstoreObjectRef = $bigstoreObjectRef;
  }
  
  public function getBigstoreObjectRef()
  {
    return $this->bigstoreObjectRef;
  }
  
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
  
  public function setCompositeMedia($compositeMedia)
  {
    $this->compositeMedia = $compositeMedia;
  }
  
  public function getCompositeMedia()
  {
    return $this->compositeMedia;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setContentTypeInfo(GdataContentTypeInfo $contentTypeInfo)
  {
    $this->contentTypeInfo = $contentTypeInfo;
  }
  
  public function getContentTypeInfo()
  {
    return $this->contentTypeInfo;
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
  
  public function setDiffChecksumsResponse(GdataDiffChecksumsResponse $diffChecksumsResponse)
  {
    $this->diffChecksumsResponse = $diffChecksumsResponse;
  }
  
  public function getDiffChecksumsResponse()
  {
    return $this->diffChecksumsResponse;
  }
  
  public function setDiffDownloadResponse(GdataDiffDownloadResponse $diffDownloadResponse)
  {
    $this->diffDownloadResponse = $diffDownloadResponse;
  }
  
  public function getDiffDownloadResponse()
  {
    return $this->diffDownloadResponse;
  }
  
  public function setDiffUploadRequest(GdataDiffUploadRequest $diffUploadRequest)
  {
    $this->diffUploadRequest = $diffUploadRequest;
  }
  
  public function getDiffUploadRequest()
  {
    return $this->diffUploadRequest;
  }
  
  public function setDiffUploadResponse(GdataDiffUploadResponse $diffUploadResponse)
  {
    $this->diffUploadResponse = $diffUploadResponse;
  }
  
  public function getDiffUploadResponse()
  {
    return $this->diffUploadResponse;
  }
  
  public function setDiffVersionResponse(GdataDiffVersionResponse $diffVersionResponse)
  {
    $this->diffVersionResponse = $diffVersionResponse;
  }
  
  public function getDiffVersionResponse()
  {
    return $this->diffVersionResponse;
  }
  
  public function setDownloadParameters(GdataDownloadParameters $downloadParameters)
  {
    $this->downloadParameters = $downloadParameters;
  }
  
  public function getDownloadParameters()
  {
    return $this->downloadParameters;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setHashVerified($hashVerified)
  {
    $this->hashVerified = $hashVerified;
  }
  
  public function getHashVerified()
  {
    return $this->hashVerified;
  }
  
  public function setInline($inline)
  {
    $this->inline = $inline;
  }
  
  public function getInline()
  {
    return $this->inline;
  }
  
  public function setIsPotentialRetry($isPotentialRetry)
  {
    $this->isPotentialRetry = $isPotentialRetry;
  }
  
  public function getIsPotentialRetry()
  {
    return $this->isPotentialRetry;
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
  
  public function setMediaId($mediaId)
  {
    $this->mediaId = $mediaId;
  }
  
  public function getMediaId()
  {
    return $this->mediaId;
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
  
  public function setSha256Hash($sha256Hash)
  {
    $this->sha256Hash = $sha256Hash;
  }
  
  public function getSha256Hash()
  {
    return $this->sha256Hash;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setToken($token)
  {
    $this->token = $token;
  }
  
  public function getToken()
  {
    return $this->token;
  }
}


class_alias(GdataMedia::class, 'Google_Service_FirebaseAppDistribution_GdataMedia');

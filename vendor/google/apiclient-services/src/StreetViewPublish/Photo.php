<?php


namespace Google\Service\StreetViewPublish;

class Photo extends \Google\Collection
{
  
  public const MAPS_PUBLISH_STATUS_UNSPECIFIED_MAPS_PUBLISH_STATUS = 'UNSPECIFIED_MAPS_PUBLISH_STATUS';
  
  public const MAPS_PUBLISH_STATUS_PUBLISHED = 'PUBLISHED';
  
  public const MAPS_PUBLISH_STATUS_REJECTED_UNKNOWN = 'REJECTED_UNKNOWN';
  
  public const TRANSFER_STATUS_TRANSFER_STATUS_UNKNOWN = 'TRANSFER_STATUS_UNKNOWN';
  
  public const TRANSFER_STATUS_NEVER_TRANSFERRED = 'NEVER_TRANSFERRED';
  
  public const TRANSFER_STATUS_PENDING = 'PENDING';
  
  public const TRANSFER_STATUS_COMPLETED = 'COMPLETED';
  
  public const TRANSFER_STATUS_REJECTED = 'REJECTED';
  
  public const TRANSFER_STATUS_EXPIRED = 'EXPIRED';
  
  public const TRANSFER_STATUS_CANCELLED = 'CANCELLED';
  
  public const TRANSFER_STATUS_RECEIVED_VIA_TRANSFER = 'RECEIVED_VIA_TRANSFER';
  protected $collection_key = 'places';
  
  public $captureTime;
  protected $connectionsType = Connection::class;
  protected $connectionsDataType = 'array';
  
  public $downloadUrl;
  
  public $mapsPublishStatus;
  protected $photoIdType = PhotoId::class;
  protected $photoIdDataType = '';
  protected $placesType = Place::class;
  protected $placesDataType = 'array';
  protected $poseType = Pose::class;
  protected $poseDataType = '';
  
  public $shareLink;
  
  public $thumbnailUrl;
  
  public $transferStatus;
  protected $uploadReferenceType = UploadRef::class;
  protected $uploadReferenceDataType = '';
  
  public $uploadTime;
  
  public $viewCount;

  
  public function setCaptureTime($captureTime)
  {
    $this->captureTime = $captureTime;
  }
  
  public function getCaptureTime()
  {
    return $this->captureTime;
  }
  
  public function setConnections($connections)
  {
    $this->connections = $connections;
  }
  
  public function getConnections()
  {
    return $this->connections;
  }
  
  public function setDownloadUrl($downloadUrl)
  {
    $this->downloadUrl = $downloadUrl;
  }
  
  public function getDownloadUrl()
  {
    return $this->downloadUrl;
  }
  
  public function setMapsPublishStatus($mapsPublishStatus)
  {
    $this->mapsPublishStatus = $mapsPublishStatus;
  }
  
  public function getMapsPublishStatus()
  {
    return $this->mapsPublishStatus;
  }
  
  public function setPhotoId(PhotoId $photoId)
  {
    $this->photoId = $photoId;
  }
  
  public function getPhotoId()
  {
    return $this->photoId;
  }
  
  public function setPlaces($places)
  {
    $this->places = $places;
  }
  
  public function getPlaces()
  {
    return $this->places;
  }
  
  public function setPose(Pose $pose)
  {
    $this->pose = $pose;
  }
  
  public function getPose()
  {
    return $this->pose;
  }
  
  public function setShareLink($shareLink)
  {
    $this->shareLink = $shareLink;
  }
  
  public function getShareLink()
  {
    return $this->shareLink;
  }
  
  public function setThumbnailUrl($thumbnailUrl)
  {
    $this->thumbnailUrl = $thumbnailUrl;
  }
  
  public function getThumbnailUrl()
  {
    return $this->thumbnailUrl;
  }
  
  public function setTransferStatus($transferStatus)
  {
    $this->transferStatus = $transferStatus;
  }
  
  public function getTransferStatus()
  {
    return $this->transferStatus;
  }
  
  public function setUploadReference(UploadRef $uploadReference)
  {
    $this->uploadReference = $uploadReference;
  }
  
  public function getUploadReference()
  {
    return $this->uploadReference;
  }
  
  public function setUploadTime($uploadTime)
  {
    $this->uploadTime = $uploadTime;
  }
  
  public function getUploadTime()
  {
    return $this->uploadTime;
  }
  
  public function setViewCount($viewCount)
  {
    $this->viewCount = $viewCount;
  }
  
  public function getViewCount()
  {
    return $this->viewCount;
  }
}


class_alias(Photo::class, 'Google_Service_StreetViewPublish_Photo');

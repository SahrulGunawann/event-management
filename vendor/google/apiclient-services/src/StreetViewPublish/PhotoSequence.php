<?php


namespace Google\Service\StreetViewPublish;

class PhotoSequence extends \Google\Collection
{
  
  public const FAILURE_REASON_PROCESSING_FAILURE_REASON_UNSPECIFIED = 'PROCESSING_FAILURE_REASON_UNSPECIFIED';
  
  public const FAILURE_REASON_LOW_RESOLUTION = 'LOW_RESOLUTION';
  
  public const FAILURE_REASON_DUPLICATE = 'DUPLICATE';
  
  public const FAILURE_REASON_INSUFFICIENT_GPS = 'INSUFFICIENT_GPS';
  
  public const FAILURE_REASON_NO_OVERLAP_GPS = 'NO_OVERLAP_GPS';
  
  public const FAILURE_REASON_INVALID_GPS = 'INVALID_GPS';
  
  public const FAILURE_REASON_FAILED_TO_REFINE_POSITIONS = 'FAILED_TO_REFINE_POSITIONS';
  
  public const FAILURE_REASON_TAKEDOWN = 'TAKEDOWN';
  
  public const FAILURE_REASON_CORRUPT_VIDEO = 'CORRUPT_VIDEO';
  
  public const FAILURE_REASON_INTERNAL = 'INTERNAL';
  
  public const FAILURE_REASON_INVALID_VIDEO_FORMAT = 'INVALID_VIDEO_FORMAT';
  
  public const FAILURE_REASON_INVALID_VIDEO_DIMENSIONS = 'INVALID_VIDEO_DIMENSIONS';
  
  public const FAILURE_REASON_INVALID_CAPTURE_TIME = 'INVALID_CAPTURE_TIME';
  
  public const FAILURE_REASON_GPS_DATA_GAP = 'GPS_DATA_GAP';
  
  public const FAILURE_REASON_JUMPY_GPS = 'JUMPY_GPS';
  
  public const FAILURE_REASON_INVALID_IMU = 'INVALID_IMU';
  
  public const FAILURE_REASON_INSUFFICIENT_IMU = 'INSUFFICIENT_IMU';
  
  public const FAILURE_REASON_INSUFFICIENT_OVERLAP_TIME_SERIES = 'INSUFFICIENT_OVERLAP_TIME_SERIES';
  
  public const FAILURE_REASON_IMU_DATA_GAP = 'IMU_DATA_GAP';
  
  public const FAILURE_REASON_UNSUPPORTED_CAMERA = 'UNSUPPORTED_CAMERA';
  
  public const FAILURE_REASON_NOT_OUTDOORS = 'NOT_OUTDOORS';
  
  public const FAILURE_REASON_INSUFFICIENT_VIDEO_FRAMES = 'INSUFFICIENT_VIDEO_FRAMES';
  
  public const FAILURE_REASON_INSUFFICIENT_MOVEMENT = 'INSUFFICIENT_MOVEMENT';
  
  public const FAILURE_REASON_MAST_DOWN = 'MAST_DOWN';
  
  public const FAILURE_REASON_CAMERA_COVERED = 'CAMERA_COVERED';
  
  public const GPS_SOURCE_PHOTO_SEQUENCE = 'PHOTO_SEQUENCE';
  
  public const GPS_SOURCE_CAMERA_MOTION_METADATA_TRACK = 'CAMERA_MOTION_METADATA_TRACK';
  
  public const PROCESSING_STATE_PROCESSING_STATE_UNSPECIFIED = 'PROCESSING_STATE_UNSPECIFIED';
  
  public const PROCESSING_STATE_PENDING = 'PENDING';
  
  public const PROCESSING_STATE_PROCESSING = 'PROCESSING';
  
  public const PROCESSING_STATE_PROCESSED = 'PROCESSED';
  
  public const PROCESSING_STATE_FAILED = 'FAILED';
  protected $collection_key = 'rawGpsTimeline';
  
  public $captureTimeOverride;
  
  public $distanceMeters;
  protected $failureDetailsType = ProcessingFailureDetails::class;
  protected $failureDetailsDataType = '';
  
  public $failureReason;
  
  public $filename;
  
  public $gpsSource;
  
  public $id;
  protected $imuType = Imu::class;
  protected $imuDataType = '';
  protected $photosType = Photo::class;
  protected $photosDataType = 'array';
  
  public $processingState;
  protected $rawGpsTimelineType = Pose::class;
  protected $rawGpsTimelineDataType = 'array';
  protected $sequenceBoundsType = LatLngBounds::class;
  protected $sequenceBoundsDataType = '';
  protected $uploadReferenceType = UploadRef::class;
  protected $uploadReferenceDataType = '';
  
  public $uploadTime;
  
  public $viewCount;

  
  public function setCaptureTimeOverride($captureTimeOverride)
  {
    $this->captureTimeOverride = $captureTimeOverride;
  }
  
  public function getCaptureTimeOverride()
  {
    return $this->captureTimeOverride;
  }
  public function setDistanceMeters($distanceMeters)
  {
    $this->distanceMeters = $distanceMeters;
  }
  public function getDistanceMeters()
  {
    return $this->distanceMeters;
  }
  
  public function setFailureDetails(ProcessingFailureDetails $failureDetails)
  {
    $this->failureDetails = $failureDetails;
  }
  
  public function getFailureDetails()
  {
    return $this->failureDetails;
  }
  
  public function setFailureReason($failureReason)
  {
    $this->failureReason = $failureReason;
  }
  
  public function getFailureReason()
  {
    return $this->failureReason;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setGpsSource($gpsSource)
  {
    $this->gpsSource = $gpsSource;
  }
  
  public function getGpsSource()
  {
    return $this->gpsSource;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setImu(Imu $imu)
  {
    $this->imu = $imu;
  }
  
  public function getImu()
  {
    return $this->imu;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
  }
  
  public function setProcessingState($processingState)
  {
    $this->processingState = $processingState;
  }
  
  public function getProcessingState()
  {
    return $this->processingState;
  }
  
  public function setRawGpsTimeline($rawGpsTimeline)
  {
    $this->rawGpsTimeline = $rawGpsTimeline;
  }
  
  public function getRawGpsTimeline()
  {
    return $this->rawGpsTimeline;
  }
  
  public function setSequenceBounds(LatLngBounds $sequenceBounds)
  {
    $this->sequenceBounds = $sequenceBounds;
  }
  
  public function getSequenceBounds()
  {
    return $this->sequenceBounds;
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


class_alias(PhotoSequence::class, 'Google_Service_StreetViewPublish_PhotoSequence');

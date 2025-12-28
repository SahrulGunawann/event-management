<?php


namespace Google\Service\Dfareporting;

class CreativeAsset extends \Google\Collection
{
  public const ALIGNMENT_ALIGNMENT_TOP = 'ALIGNMENT_TOP';
  public const ALIGNMENT_ALIGNMENT_RIGHT = 'ALIGNMENT_RIGHT';
  public const ALIGNMENT_ALIGNMENT_BOTTOM = 'ALIGNMENT_BOTTOM';
  public const ALIGNMENT_ALIGNMENT_LEFT = 'ALIGNMENT_LEFT';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_FLASH = 'ARTWORK_TYPE_FLASH';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_HTML5 = 'ARTWORK_TYPE_HTML5';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_MIXED = 'ARTWORK_TYPE_MIXED';
  
  public const ARTWORK_TYPE_ARTWORK_TYPE_IMAGE = 'ARTWORK_TYPE_IMAGE';
  
  public const CHILD_ASSET_TYPE_CHILD_ASSET_TYPE_FLASH = 'CHILD_ASSET_TYPE_FLASH';
  
  public const CHILD_ASSET_TYPE_CHILD_ASSET_TYPE_VIDEO = 'CHILD_ASSET_TYPE_VIDEO';
  
  public const CHILD_ASSET_TYPE_CHILD_ASSET_TYPE_IMAGE = 'CHILD_ASSET_TYPE_IMAGE';
  
  public const CHILD_ASSET_TYPE_CHILD_ASSET_TYPE_DATA = 'CHILD_ASSET_TYPE_DATA';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_INPAGE = 'ASSET_DISPLAY_TYPE_INPAGE';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_FLOATING = 'ASSET_DISPLAY_TYPE_FLOATING';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_OVERLAY = 'ASSET_DISPLAY_TYPE_OVERLAY';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_EXPANDING = 'ASSET_DISPLAY_TYPE_EXPANDING';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_FLASH_IN_FLASH = 'ASSET_DISPLAY_TYPE_FLASH_IN_FLASH';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_FLASH_IN_FLASH_EXPANDING = 'ASSET_DISPLAY_TYPE_FLASH_IN_FLASH_EXPANDING';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_PEEL_DOWN = 'ASSET_DISPLAY_TYPE_PEEL_DOWN';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_VPAID_LINEAR = 'ASSET_DISPLAY_TYPE_VPAID_LINEAR';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_VPAID_NON_LINEAR = 'ASSET_DISPLAY_TYPE_VPAID_NON_LINEAR';
  
  public const DISPLAY_TYPE_ASSET_DISPLAY_TYPE_BACKDROP = 'ASSET_DISPLAY_TYPE_BACKDROP';
  
  public const DURATION_TYPE_ASSET_DURATION_TYPE_AUTO = 'ASSET_DURATION_TYPE_AUTO';
  
  public const DURATION_TYPE_ASSET_DURATION_TYPE_NONE = 'ASSET_DURATION_TYPE_NONE';
  
  public const DURATION_TYPE_ASSET_DURATION_TYPE_CUSTOM = 'ASSET_DURATION_TYPE_CUSTOM';
  public const ORIENTATION_LANDSCAPE = 'LANDSCAPE';
  public const ORIENTATION_PORTRAIT = 'PORTRAIT';
  public const ORIENTATION_SQUARE = 'SQUARE';
  
  public const POSITION_LEFT_UNIT_OFFSET_UNIT_PIXEL = 'OFFSET_UNIT_PIXEL';
  
  public const POSITION_LEFT_UNIT_OFFSET_UNIT_PERCENT = 'OFFSET_UNIT_PERCENT';
  
  public const POSITION_LEFT_UNIT_OFFSET_UNIT_PIXEL_FROM_CENTER = 'OFFSET_UNIT_PIXEL_FROM_CENTER';
  
  public const POSITION_TOP_UNIT_OFFSET_UNIT_PIXEL = 'OFFSET_UNIT_PIXEL';
  
  public const POSITION_TOP_UNIT_OFFSET_UNIT_PERCENT = 'OFFSET_UNIT_PERCENT';
  
  public const POSITION_TOP_UNIT_OFFSET_UNIT_PIXEL_FROM_CENTER = 'OFFSET_UNIT_PIXEL_FROM_CENTER';
  public const ROLE_PRIMARY = 'PRIMARY';
  public const ROLE_BACKUP_IMAGE = 'BACKUP_IMAGE';
  public const ROLE_ADDITIONAL_IMAGE = 'ADDITIONAL_IMAGE';
  public const ROLE_ADDITIONAL_FLASH = 'ADDITIONAL_FLASH';
  public const ROLE_PARENT_VIDEO = 'PARENT_VIDEO';
  public const ROLE_TRANSCODED_VIDEO = 'TRANSCODED_VIDEO';
  public const ROLE_OTHER = 'OTHER';
  public const ROLE_ALTERNATE_VIDEO = 'ALTERNATE_VIDEO';
  public const ROLE_PARENT_AUDIO = 'PARENT_AUDIO';
  public const ROLE_TRANSCODED_AUDIO = 'TRANSCODED_AUDIO';
  
  public const START_TIME_TYPE_ASSET_START_TIME_TYPE_NONE = 'ASSET_START_TIME_TYPE_NONE';
  
  public const START_TIME_TYPE_ASSET_START_TIME_TYPE_CUSTOM = 'ASSET_START_TIME_TYPE_CUSTOM';
  
  public const WINDOW_MODE_OPAQUE = 'OPAQUE';
  
  public const WINDOW_MODE_WINDOW = 'WINDOW';
  
  public const WINDOW_MODE_TRANSPARENT = 'TRANSPARENT';
  protected $collection_key = 'detectedFeatures';
  
  public $actionScript3;
  
  public $active;
  protected $additionalSizesType = Size::class;
  protected $additionalSizesDataType = 'array';
  
  public $alignment;
  
  public $artworkType;
  protected $assetIdentifierType = CreativeAssetId::class;
  protected $assetIdentifierDataType = '';
  
  public $audioBitRate;
  
  public $audioSampleRate;
  protected $backupImageExitType = CreativeCustomEvent::class;
  protected $backupImageExitDataType = '';
  
  public $bitRate;
  
  public $childAssetType;
  protected $collapsedSizeType = Size::class;
  protected $collapsedSizeDataType = '';
  
  public $companionCreativeIds;
  
  public $customStartTimeValue;
  
  public $detectedFeatures;
  
  public $displayType;
  
  public $duration;
  
  public $durationType;
  protected $expandedDimensionType = Size::class;
  protected $expandedDimensionDataType = '';
  
  public $fileSize;
  
  public $flashVersion;
  
  public $frameRate;
  
  public $hideFlashObjects;
  
  public $hideSelectionBoxes;
  
  public $horizontallyLocked;
  
  public $id;
  protected $idDimensionValueType = DimensionValue::class;
  protected $idDimensionValueDataType = '';
  
  public $mediaDuration;
  
  public $mimeType;
  protected $offsetType = OffsetPosition::class;
  protected $offsetDataType = '';
  
  public $orientation;
  
  public $originalBackup;
  
  public $politeLoad;
  protected $positionType = OffsetPosition::class;
  protected $positionDataType = '';
  
  public $positionLeftUnit;
  
  public $positionTopUnit;
  
  public $progressiveServingUrl;
  
  public $pushdown;
  
  public $pushdownDuration;
  
  public $role;
  protected $sizeType = Size::class;
  protected $sizeDataType = '';
  
  public $sslCompliant;
  
  public $startTimeType;
  
  public $streamingServingUrl;
  
  public $transparency;
  
  public $verticallyLocked;
  
  public $windowMode;
  
  public $zIndex;
  
  public $zipFilename;
  
  public $zipFilesize;

  
  public function setActionScript3($actionScript3)
  {
    $this->actionScript3 = $actionScript3;
  }
  
  public function getActionScript3()
  {
    return $this->actionScript3;
  }
  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setAdditionalSizes($additionalSizes)
  {
    $this->additionalSizes = $additionalSizes;
  }
  
  public function getAdditionalSizes()
  {
    return $this->additionalSizes;
  }
  
  public function setAlignment($alignment)
  {
    $this->alignment = $alignment;
  }
  
  public function getAlignment()
  {
    return $this->alignment;
  }
  
  public function setArtworkType($artworkType)
  {
    $this->artworkType = $artworkType;
  }
  
  public function getArtworkType()
  {
    return $this->artworkType;
  }
  
  public function setAssetIdentifier(CreativeAssetId $assetIdentifier)
  {
    $this->assetIdentifier = $assetIdentifier;
  }
  
  public function getAssetIdentifier()
  {
    return $this->assetIdentifier;
  }
  
  public function setAudioBitRate($audioBitRate)
  {
    $this->audioBitRate = $audioBitRate;
  }
  
  public function getAudioBitRate()
  {
    return $this->audioBitRate;
  }
  
  public function setAudioSampleRate($audioSampleRate)
  {
    $this->audioSampleRate = $audioSampleRate;
  }
  
  public function getAudioSampleRate()
  {
    return $this->audioSampleRate;
  }
  
  public function setBackupImageExit(CreativeCustomEvent $backupImageExit)
  {
    $this->backupImageExit = $backupImageExit;
  }
  
  public function getBackupImageExit()
  {
    return $this->backupImageExit;
  }
  
  public function setBitRate($bitRate)
  {
    $this->bitRate = $bitRate;
  }
  
  public function getBitRate()
  {
    return $this->bitRate;
  }
  
  public function setChildAssetType($childAssetType)
  {
    $this->childAssetType = $childAssetType;
  }
  
  public function getChildAssetType()
  {
    return $this->childAssetType;
  }
  
  public function setCollapsedSize(Size $collapsedSize)
  {
    $this->collapsedSize = $collapsedSize;
  }
  
  public function getCollapsedSize()
  {
    return $this->collapsedSize;
  }
  
  public function setCompanionCreativeIds($companionCreativeIds)
  {
    $this->companionCreativeIds = $companionCreativeIds;
  }
  
  public function getCompanionCreativeIds()
  {
    return $this->companionCreativeIds;
  }
  
  public function setCustomStartTimeValue($customStartTimeValue)
  {
    $this->customStartTimeValue = $customStartTimeValue;
  }
  
  public function getCustomStartTimeValue()
  {
    return $this->customStartTimeValue;
  }
  
  public function setDetectedFeatures($detectedFeatures)
  {
    $this->detectedFeatures = $detectedFeatures;
  }
  
  public function getDetectedFeatures()
  {
    return $this->detectedFeatures;
  }
  
  public function setDisplayType($displayType)
  {
    $this->displayType = $displayType;
  }
  
  public function getDisplayType()
  {
    return $this->displayType;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setDurationType($durationType)
  {
    $this->durationType = $durationType;
  }
  
  public function getDurationType()
  {
    return $this->durationType;
  }
  
  public function setExpandedDimension(Size $expandedDimension)
  {
    $this->expandedDimension = $expandedDimension;
  }
  
  public function getExpandedDimension()
  {
    return $this->expandedDimension;
  }
  
  public function setFileSize($fileSize)
  {
    $this->fileSize = $fileSize;
  }
  
  public function getFileSize()
  {
    return $this->fileSize;
  }
  
  public function setFlashVersion($flashVersion)
  {
    $this->flashVersion = $flashVersion;
  }
  
  public function getFlashVersion()
  {
    return $this->flashVersion;
  }
  
  public function setFrameRate($frameRate)
  {
    $this->frameRate = $frameRate;
  }
  
  public function getFrameRate()
  {
    return $this->frameRate;
  }
  
  public function setHideFlashObjects($hideFlashObjects)
  {
    $this->hideFlashObjects = $hideFlashObjects;
  }
  
  public function getHideFlashObjects()
  {
    return $this->hideFlashObjects;
  }
  
  public function setHideSelectionBoxes($hideSelectionBoxes)
  {
    $this->hideSelectionBoxes = $hideSelectionBoxes;
  }
  
  public function getHideSelectionBoxes()
  {
    return $this->hideSelectionBoxes;
  }
  
  public function setHorizontallyLocked($horizontallyLocked)
  {
    $this->horizontallyLocked = $horizontallyLocked;
  }
  
  public function getHorizontallyLocked()
  {
    return $this->horizontallyLocked;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIdDimensionValue(DimensionValue $idDimensionValue)
  {
    $this->idDimensionValue = $idDimensionValue;
  }
  
  public function getIdDimensionValue()
  {
    return $this->idDimensionValue;
  }
  
  public function setMediaDuration($mediaDuration)
  {
    $this->mediaDuration = $mediaDuration;
  }
  
  public function getMediaDuration()
  {
    return $this->mediaDuration;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setOffset(OffsetPosition $offset)
  {
    $this->offset = $offset;
  }
  
  public function getOffset()
  {
    return $this->offset;
  }
  
  public function setOrientation($orientation)
  {
    $this->orientation = $orientation;
  }
  
  public function getOrientation()
  {
    return $this->orientation;
  }
  
  public function setOriginalBackup($originalBackup)
  {
    $this->originalBackup = $originalBackup;
  }
  
  public function getOriginalBackup()
  {
    return $this->originalBackup;
  }
  
  public function setPoliteLoad($politeLoad)
  {
    $this->politeLoad = $politeLoad;
  }
  
  public function getPoliteLoad()
  {
    return $this->politeLoad;
  }
  
  public function setPosition(OffsetPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setPositionLeftUnit($positionLeftUnit)
  {
    $this->positionLeftUnit = $positionLeftUnit;
  }
  
  public function getPositionLeftUnit()
  {
    return $this->positionLeftUnit;
  }
  
  public function setPositionTopUnit($positionTopUnit)
  {
    $this->positionTopUnit = $positionTopUnit;
  }
  
  public function getPositionTopUnit()
  {
    return $this->positionTopUnit;
  }
  
  public function setProgressiveServingUrl($progressiveServingUrl)
  {
    $this->progressiveServingUrl = $progressiveServingUrl;
  }
  
  public function getProgressiveServingUrl()
  {
    return $this->progressiveServingUrl;
  }
  
  public function setPushdown($pushdown)
  {
    $this->pushdown = $pushdown;
  }
  
  public function getPushdown()
  {
    return $this->pushdown;
  }
  
  public function setPushdownDuration($pushdownDuration)
  {
    $this->pushdownDuration = $pushdownDuration;
  }
  
  public function getPushdownDuration()
  {
    return $this->pushdownDuration;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
  
  public function setSize(Size $size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setSslCompliant($sslCompliant)
  {
    $this->sslCompliant = $sslCompliant;
  }
  
  public function getSslCompliant()
  {
    return $this->sslCompliant;
  }
  
  public function setStartTimeType($startTimeType)
  {
    $this->startTimeType = $startTimeType;
  }
  
  public function getStartTimeType()
  {
    return $this->startTimeType;
  }
  
  public function setStreamingServingUrl($streamingServingUrl)
  {
    $this->streamingServingUrl = $streamingServingUrl;
  }
  
  public function getStreamingServingUrl()
  {
    return $this->streamingServingUrl;
  }
  
  public function setTransparency($transparency)
  {
    $this->transparency = $transparency;
  }
  
  public function getTransparency()
  {
    return $this->transparency;
  }
  
  public function setVerticallyLocked($verticallyLocked)
  {
    $this->verticallyLocked = $verticallyLocked;
  }
  
  public function getVerticallyLocked()
  {
    return $this->verticallyLocked;
  }
  
  public function setWindowMode($windowMode)
  {
    $this->windowMode = $windowMode;
  }
  
  public function getWindowMode()
  {
    return $this->windowMode;
  }
  
  public function setZIndex($zIndex)
  {
    $this->zIndex = $zIndex;
  }
  
  public function getZIndex()
  {
    return $this->zIndex;
  }
  
  public function setZipFilename($zipFilename)
  {
    $this->zipFilename = $zipFilename;
  }
  
  public function getZipFilename()
  {
    return $this->zipFilename;
  }
  
  public function setZipFilesize($zipFilesize)
  {
    $this->zipFilesize = $zipFilesize;
  }
  
  public function getZipFilesize()
  {
    return $this->zipFilesize;
  }
}


class_alias(CreativeAsset::class, 'Google_Service_Dfareporting_CreativeAsset');
